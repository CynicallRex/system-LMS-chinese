<?php

namespace App\Console\Commands;

use App\Models\Vocabulary;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use JsonException;
use Throwable;

class ImportHskVocabularyJson extends Command
{
    protected $signature = 'hsk:import-vocabulary-json
                            {file : Ruta del archivo JSON}
                            {--level=1 : Nivel HSK que se importará (1, 2 o 3)}
                            {--syllabus-version=HSK3.0-2025 : Versión del programa HSK}
                            {--dry-run : Validar sin guardar}
                            {--expected= : Cantidad esperada de palabras (opcional)}';

    protected $description = 'Valida e importa vocabulario HSK 3.0 desde JSON';

    public function handle(): int
    {
        $path = $this->argument('file');
        $level = filter_var(
            $this->option('level'),
            FILTER_VALIDATE_INT
        );
        $version = trim((string) $this->option('syllabus-version'));
        $expectedOption = $this->option('expected');

        if ($level === false || !in_array($level, [1, 2, 3], true)) {
            $this->error('El nivel debe ser 1, 2 o 3.');
            return self::FAILURE;
        }

        if ($version === '') {
            $this->error('La versión del programa HSK no puede estar vacía.');
            return self::FAILURE;
        }

        $expected = null;

        if ($expectedOption !== null && $expectedOption !== '') {
            $expected = filter_var(
                $expectedOption,
                FILTER_VALIDATE_INT
            );

            if ($expected === false || $expected < 1) {
                $this->error('--expected debe ser un entero mayor que cero.');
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
        } catch (JsonException $e) {
            $this->error('JSON inválido: ' . $e->getMessage());
            return self::FAILURE;
        }

        if (
            !is_array($document)
            || !isset($document['words'])
            || !is_array($document['words'])
        ) {
            $this->error('El JSON no contiene una lista words válida.');
            return self::FAILURE;
        }

        $entries = array_values(array_filter(
            $document['words'],
            fn ($entry) => is_array($entry)
                && (int) ($entry['level'] ?? 0) === $level
        ));

        if ($entries === []) {
            $this->error("No se encontraron palabras para el nivel HSK {$level}.");
            return self::FAILURE;
        }

        if ($expected !== null && count($entries) !== $expected) {
            $this->error(
                "Se esperaban {$expected} palabras del nivel HSK {$level}; "
                . 'se encontraron ' . count($entries) . '.'
            );
            return self::FAILURE;
        }

        $errors = [];

        foreach ($entries as $index => $entry) {
            $row = $index + 1;

            $validator = Validator::make($entry, [
                'level' => ['required', 'integer', "in:{$level}"],
                'hanzi' => ['required', 'string', 'max:100'],
                'pinyin' => ['required', 'string', 'max:150'],
                'tones' => ['required', 'string', 'max:100'],
                'meaning' => ['required', 'string'],
                'exampleChinese' => ['required', 'string'],
                'examplePinyin' => ['required', 'string'],
                'exampleSpanish' => ['required', 'string'],
            ]);

            if ($validator->fails()) {
                $errors[] = "Entrada {$row}: "
                    . $validator->errors()->first();
                continue;
            }

            foreach ([
                'hanzi',
                'pinyin',
                'tones',
                'meaning',
                'exampleChinese',
                'examplePinyin',
                'exampleSpanish',
            ] as $field) {
                if (trim($entry[$field]) === '') {
                    $errors[] = "Entrada {$row}: {$field} está vacío.";
                    break;
                }
            }
        }

        if ($errors !== []) {
            $this->error('Se encontraron errores en el contenido:');

            foreach (array_slice($errors, 0, 20) as $error) {
                $this->line("- {$error}");
            }

            if (count($errors) > 20) {
                $this->line(
                    'Errores adicionales: ' . (count($errors) - 20)
                );
            }

            return self::FAILURE;
        }

        $this->info("Palabras validadas del nivel HSK {$level}: " . count($entries));
        $this->line("Versión del programa: {$version}");
        $this->line('Archivo JSON válido y campos obligatorios completos.');

        if ($this->option('dry-run')) {
            $this->info('Prueba completada: no se guardaron registros.');
            return self::SUCCESS;
        }

        $existing = Vocabulary::query()
            ->where('syllabus_version', $version)
            ->where('source_level', $level)
            ->exists();

        if ($existing) {
            $this->error(
                "Ya existen registros para la versión {$version}, nivel HSK {$level}. "
                . 'No se importó nada para evitar duplicados.'
            );
            return self::FAILURE;
        }

        $sourceUrl = 'https://gushichinese.com/es/hsk-3.0/downloads';
        $sourcePage = "https://gushichinese.com/es/hsk-3.0/palabras/{$level}";
        $license = 'CC BY-SA 4.0';

        $attribution = ($document['attribution']
            ?? 'The complete HSK 3.0 syllabus by Gushi')
            . ' | Licencia original: '
            . ($document['license']
                ?? 'CC BY-SA 4.0 — https://creativecommons.org/licenses/by-sa/4.0/');

        try {
            DB::transaction(function () use (
                $entries,
                $version,
                $level,
                $sourceUrl,
                $sourcePage,
                $license,
                $attribution
            ) {
                foreach ($entries as $index => $entry) {
                    Vocabulary::create([
                        'syllabus_version' => $version,

                        // Numeración local del nivel, no número oficial.
                        'syllabus_number' => $index + 1,

                        'hanzi' => $entry['hanzi'],
                        'pinyin' => $entry['pinyin'],
                        'pinyin_normalized' => null,
                        'tones' => (string) $entry['tones'],

                        'part_of_speech' => null,
                        'meaning_es' => $entry['meaning'],
                        'meaning_en' => null,
                        'notes' => null,

                        'source_reference' => $sourcePage,
                        'validation_status' => 'pending',

                        'example_chinese' => $entry['exampleChinese'],
                        'example_pinyin' => $entry['examplePinyin'],
                        'example_spanish' => $entry['exampleSpanish'],

                        'source_license' => $license,
                        'source_url' => $sourceUrl,
                        'source_level' => $level,
                        'source_attribution' => $attribution,
                    ]);
                }
            });
        } catch (Throwable $e) {
            report($e);

            $this->error(
                'La importación falló y la transacción fue revertida. '
                . 'Consulta storage/logs/laravel.log para ver el detalle.'
            );

            return self::FAILURE;
        }

        $total = Vocabulary::query()
            ->where('syllabus_version', $version)
            ->where('source_level', $level)
            ->count();

        $this->info(
            "Importación completada. Nivel HSK {$level}: {$total} registros."
        );

        return self::SUCCESS;
    }
}
