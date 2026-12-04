<?php

namespace App\Console\Commands;

use App\Models\Vocabulary;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use RuntimeException;
use Throwable;

class ImportHskVocabulary extends Command
{
    protected $signature = 'hsk:import-vocabulary
                            {file : Ruta del archivo CSV}
                            {--dry-run : Validar sin guardar}
                            {--expected=300 : Cantidad esperada de entradas}';

    protected $description =
        'Valida e importa vocabulario del Nuevo HSK 3.0';

    public function handle(): int
    {
        $path = base_path($this->argument('file'));

        if (!is_file($path) || !is_readable($path)) {
            $this->error('No se encuentra el archivo o no se puede leer.');
            return self::FAILURE;
        }

        $handle = fopen($path, 'rb');

        if ($handle === false) {
            $this->error('No se pudo abrir el CSV.');
            return self::FAILURE;
        }

        try {
            $headers = fgetcsv($handle, 0, ',', '"', '');

            if ($headers === false) {
                throw new RuntimeException('El CSV está vacío.');
            }

            // Eliminar BOM de UTF-8 si existe.
            $headers[0] = preg_replace(
                '/^\xEF\xBB\xBF/',
                '',
                $headers[0]
            );

            $required = [
                'syllabus_number',
                'hanzi',
                'pinyin',
                'pinyin_normalized',
                'part_of_speech',
                'meaning_es',
                'meaning_en',
                'notes',
                'source_reference',
            ];

            if ($headers !== $required) {
                throw new RuntimeException(
                    'Los encabezados no coinciden con el formato esperado.'
                );
            }

            $rows = [];
            $line = 1;
            $seenNumbers = [];

            while (($values = fgetcsv(
                $handle,
                0,
                ',',
                '"',
                ''
            )) !== false) {
                $line++;

                if ($values === [null] || $values === []) {
                    continue;
                }

                if (count($values) !== count($headers)) {
                    throw new RuntimeException(
                        "Número de columnas incorrecto en la fila {$line}."
                    );
                }

                $row = array_combine($headers, $values);

                $validator = Validator::make($row, [
                    'syllabus_number' => [
                        'required',
                        'integer',
                        'min:1',
                        'max:65535',
                    ],
                    'hanzi' => ['required', 'string', 'max:100'],
                    'pinyin' => ['required', 'string', 'max:150'],
                    'pinyin_normalized' => [
                        'nullable', 'string', 'max:150',
                    ],
                    'part_of_speech' => [
                        'nullable', 'string', 'max:50',
                    ],
                    'meaning_es' => ['nullable', 'string'],
                    'meaning_en' => ['nullable', 'string'],
                    'notes' => ['nullable', 'string'],
                    'source_reference' => [
                        'nullable', 'string', 'max:255',
                    ],
                ]);

                if ($validator->fails()) {
                    throw new RuntimeException(
                        "Datos inválidos en la fila {$line}: "
                        . $validator->errors()->first()
                    );
                }

                $row['syllabus_number'] =
                    (int) $row['syllabus_number'];

                if (isset($seenNumbers[$row['syllabus_number']])) {
                    throw new RuntimeException(
                        'Número curricular duplicado: '
                        . $row['syllabus_number']
                    );
                }

                $seenNumbers[$row['syllabus_number']] = true;

                foreach ($row as $key => $value) {
                    $row[$key] = $value === '' ? null : $value;
                }

                $rows[] = $row;
            }

            $expected = (int) $this->option('expected');

            if ($expected > 0 && count($rows) !== $expected) {
                throw new RuntimeException(
                    'Se esperaban ' . $expected
                    . ' entradas, pero se encontraron '
                    . count($rows) . '.'
                );
            }

            if (count($rows) === 0) {
                throw new RuntimeException(
                    'No hay entradas para importar.'
                );
            }

            $this->info(
                'Validación correcta: ' . count($rows) . ' entradas.'
            );

            if ($this->option('dry-run')) {
                $this->info(
                    'Modo de prueba: no se guardó ningún dato.'
                );

                return self::SUCCESS;
            }

            $version = 'HSK3.0-2025';

            DB::transaction(function () use ($rows, $version) {
                if (
                    Vocabulary::where(
                        'syllabus_version',
                        $version
                    )->exists()
                ) {
                    throw new RuntimeException(
                        'Ya hay vocabulario de esta versión. '
                        . 'Se canceló la importación para evitar '
                        . 'duplicados o sobrescribir revisiones.'
                    );
                }

                foreach ($rows as $row) {
                    Vocabulary::create([
                        ...$row,
                        'syllabus_version' => $version,
                        'validation_status' => 'pending',
                    ]);
                }
            });

            $this->info('Importación completada correctamente.');

            return self::SUCCESS;
        } catch (Throwable $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        } finally {
            fclose($handle);
        }
    }
}
