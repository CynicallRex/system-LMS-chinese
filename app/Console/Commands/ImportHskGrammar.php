<?php

namespace App\Console\Commands;

use App\Models\GrammarPoint;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Throwable;

class ImportHskGrammar extends Command
{
    protected $signature = 'hsk:import-grammar
                            {file=database/seed-data/hsk-3.0/grammar-points.json : Ruta del archivo JSON}
                            {--syllabus-version=HSK3.0-2025 : Versión del programa}
                            {--level= : Nivel HSK específico (1, 2 o 3)}
                            {--dry-run : Validar sin guardar}';

    protected $description = 'Valida e importa contenidos de gramática HSK 3.0 sin sobrescribir registros';

    public function handle(): int
    {
        $path = $this->argument('file');
        $version = trim((string) $this->option('syllabus-version'));
        $levelOption = $this->option('level');

        if ($version === '') {
            $this->error('La versión del programa no puede estar vacía.');
            return self::FAILURE;
        }

        $levelFilter = null;

        if ($levelOption !== null && $levelOption !== '') {
            $levelFilter = filter_var($levelOption, FILTER_VALIDATE_INT);

            if ($levelFilter === false || !in_array($levelFilter, [1, 2, 3], true)) {
                $this->error('--level debe ser 1, 2 o 3.');
                return self::FAILURE;
            }
        }

        if (!is_file($path) || !is_readable($path)) {
            $this->error("No se encuentra el archivo o no se puede leer: {$path}");
            return self::FAILURE;
        }

        try {
            $document = json_decode(
                file_get_contents($path),
                true,
                512,
                JSON_THROW_ON_ERROR
            );
        } catch (\JsonException $e) {
            $this->error('JSON inválido: ' . $e->getMessage());
            return self::FAILURE;
        }

        if (
            !is_array($document)
            || !isset($document['metadata'])
            || !is_array($document['metadata'])
            || !isset($document['grammar_points'])
            || !is_array($document['grammar_points'])
            || $document['grammar_points'] === []
        ) {
            $this->error('El JSON debe contener metadata y una lista grammar_points no vacía.');
            return self::FAILURE;
        }

        $entries = array_values(array_filter(
            $document['grammar_points'],
            fn ($entry) => is_array($entry)
                && (
                    $levelFilter === null
                    || (int) ($entry['level'] ?? 0) === $levelFilter
                )
        ));

        if ($entries === []) {
            $this->error('No hay lecciones para el nivel solicitado.');
            return self::FAILURE;
        }

        $errors = [];
        $seenKeys = [];
        $seenSlugs = [];

        foreach ($entries as $index => $entry) {
            $row = $index + 1;

            $validator = Validator::make($entry, [
                'level' => ['required', 'integer', 'in:1,2,3'],
                'number' => ['required', 'integer', 'min:1'],
                'title' => ['required', 'string', 'max:255'],
                'slug' => ['required', 'string', 'max:255'],
                'explanation_es' => ['required', 'string'],
                'structure' => ['required', 'string'],
                'usage_notes' => ['required', 'string'],
                'common_mistakes' => ['required', 'string'],
            ]);

            if ($validator->fails()) {
                $errors[] = "Lección {$row}: " . $validator->errors()->first();
                continue;
            }

            foreach ([
                'title',
                'slug',
                'explanation_es',
                'structure',
                'usage_notes',
                'common_mistakes',
            ] as $field) {
                if (trim($entry[$field]) === '') {
                    $errors[] = "Lección {$row}: el campo {$field} está vacío.";
                }
            }

            $key = (int) $entry['level'] . ':' . (int) $entry['number'];
            $slug = trim($entry['slug']);

            if (isset($seenKeys[$key])) {
                $errors[] = "Lección {$row}: nivel y número duplicados ({$key}).";
            }

            if (isset($seenSlugs[$slug])) {
                $errors[] = "Lección {$row}: slug duplicado ({$slug}).";
            }

            $seenKeys[$key] = true;
            $seenSlugs[$slug] = true;
        }

        if ($errors !== []) {
            $this->error('Se encontraron errores en el catálogo:');

            foreach (array_slice($errors, 0, 20) as $error) {
                $this->line("- {$error}");
            }

            return self::FAILURE;
        }

        $this->info('Lecciones validadas: ' . count($entries));
        $this->line("Versión del programa: {$version}");

        $conflicts = [];

        foreach ($entries as $entry) {
            $level = (int) $entry['level'];
            $number = (int) $entry['number'];
            $slug = trim($entry['slug']);

            $existingKey = GrammarPoint::query()
                ->where('syllabus_version', $version)
                ->where('source_level', $level)
                ->where('syllabus_number', $number)
                ->exists();

            $existingSlug = GrammarPoint::query()
                ->where('slug', $slug)
                ->exists();

            if ($existingKey || $existingSlug) {
                $reason = [];

                if ($existingKey) {
                    $reason[] = "nivel {$level}, número {$number}";
                }

                if ($existingSlug) {
                    $reason[] = "slug {$slug}";
                }

                $conflicts[] = implode('; ', $reason);
            }
        }

        if ($conflicts !== []) {
            $this->error('Importación cancelada: se detectaron conflictos con registros existentes.');

            foreach (array_slice($conflicts, 0, 20) as $conflict) {
                $this->line("- {$conflict}");
            }

            $this->line('No se creó ni modificó ningún registro.');
            return self::FAILURE;
        }

        $this->info('No hay conflictos con registros existentes.');

        if ($this->option('dry-run')) {
            $this->info('DRY-RUN correcto: no se guardó ningún registro.');
            return self::SUCCESS;
        }

        $metadata = $document['metadata'];
        $sourceName = trim((string) ($metadata['source_name'] ?? ''));

        if ($sourceName === '') {
            $this->error('Falta metadata.source_name para atribuir la fuente.');
            return self::FAILURE;
        }

        $sourceUrl = isset($metadata['source_url'])
            && trim((string) $metadata['source_url']) !== ''
                ? trim((string) $metadata['source_url'])
                : null;

        $sourceLicense = isset($metadata['source_license'])
            && trim((string) $metadata['source_license']) !== ''
                ? trim((string) $metadata['source_license'])
                : null;

        try {
            DB::transaction(function () use (
                $entries,
                $version,
                $sourceName,
                $sourceUrl,
                $sourceLicense
            ) {
                foreach ($entries as $entry) {
                    GrammarPoint::create([
                        'syllabus_version' => $version,
                        'source_level' => (int) $entry['level'],
                        'syllabus_number' => (int) $entry['number'],
                        'title' => trim($entry['title']),
                        'slug' => trim($entry['slug']),
                        'explanation_es' => trim($entry['explanation_es']),
                        'structure' => trim($entry['structure']),
                        'usage_notes' => trim($entry['usage_notes']),
                        'common_mistakes' => trim($entry['common_mistakes']),
                        'source_name' => $sourceName,
                        'source_url' => $sourceUrl,
                        'source_license' => $sourceLicense,
                        'is_published' => false,
                    ]);
                }
            });
        } catch (Throwable $e) {
            report($e);

            $this->error(
                'La importación falló y la transacción fue revertida. '
                . 'Revisa storage/logs/laravel.log.'
            );

            return self::FAILURE;
        }

        $this->info('Importación completada. Registros creados: ' . count($entries));
        $this->line('Todas las lecciones permanecen sin publicar.');

        return self::SUCCESS;
    }
}
