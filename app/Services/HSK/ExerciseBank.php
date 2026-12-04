<?php

namespace App\Services\HSK;

use App\Models\Vocabulary;
use Illuminate\Support\Facades\File;

class ExerciseBank
{
    /**
     * Modalidades de ejercicios disponibles.
     *
     * "all" no es una modalidad real: es una opción del selector.
     */
    private const TYPES = [
        'multiple_choice' => 'Selección múltiple',
        'fill_blank' => 'Completar espacios',
        'reorder' => 'Ordenar palabras',
        'translation' => 'Traducción',
        'error_correction' => 'Corregir errores',
        'particle_choice' => 'Elegir partículas',
        'sentence_building' => 'Construir oraciones',
        'dialogue' => 'Diálogos',
        'comprehension' => 'Comprensión lectora',
    ];

    /**
     * Interacciones que ya tienen soporte en los evaluadores.
     *
     * No agregaremos aquí interacciones futuras hasta implementar
     * sus respectivos esquemas, presentaciones y evaluadores.
     */
    private const INTERACTIONS = [
        'single_choice' => 'Selección de una respuesta',
        'short_answer' => 'Respuesta escrita',
        'reorder' => 'Ordenar elementos',
    ];

    /**
     * Carga las lecciones disponibles de un nivel.
     *
     * Estructura esperada:
     * exercises/level-1/lesson-01.php
     * exercises/level-2/lesson-01.php
     * exercises/level-3/lesson-01.php
     */
    public function lessons(int $level = 1): array
    {
        if (!in_array($level, [1, 2, 3], true)) {
            return [];
        }

        $directory = database_path(
            "seed-data/hsk-3.0/exercises/level-{$level}"
        );

        if (!File::isDirectory($directory)) {
            return [];
        }

        $lessons = [];

        foreach (File::files($directory) as $file) {
            if (!preg_match(
                '/^lesson-(\d+)\.php$/',
                $file->getFilename(),
                $matches
            )) {
                continue;
            }

            $lessonNumber = (int) $matches[1];
            $lesson = require $file->getPathname();

            if (
                !is_array($lesson)
                || !isset($lesson['questions'])
                || !is_array($lesson['questions'])
                || empty($lesson['questions'])
            ) {
                continue;
            }

            $lesson['number'] = $lesson['number'] ?? $lessonNumber;
            $lesson['level'] = $level;
            $lesson['title'] = $lesson['title']
                ?? "Lección {$lessonNumber}";

            $lessons[$lessonNumber] = $lesson;
        }

        ksort($lessons);

        return $lessons;
    }

    /**
     * Obtiene preguntas de las lecciones seleccionadas.
     *
     * Se conserva el orden de los argumentos anteriores para
     * no romper las llamadas existentes.
     *
     * @param array $lessonNumbers Números de lecciones.
     * @param array $types Modalidades seleccionadas.
     * @param string $difficulty Dificultad o "mixed".
     * @param int $level Nivel HSK.
     */
    
public function getQuestions(
    array $lessonNumbers,
    array $types = [],
    string $difficulty = 'mixed',
    int $level = 1
): array {
    $questions = [];

    // Normalizar las lecciones seleccionadas.
    $lessonNumbers = array_values(array_unique(
        array_filter(
            array_map('intval', $lessonNumbers),
            fn ($number) => $number > 0
        )
    ));

    sort($lessonNumbers);

    if (empty($lessonNumbers)) {
        return [];
    }

    // "all" representa todas las modalidades.
    $includeAllTypes = empty($types)
        || in_array('all', $types, true);

    // Facilita comprobar si una pregunta cumple
    // todos sus requisitos gramaticales.
    $selectedLessons = array_fill_keys(
        $lessonNumbers,
        true
    );

    /*
     * IMPORTANTE:
     * Recorremos todos los archivos de lecciones disponibles.
     *
     * No filtramos por el archivo físico donde está guardada
     * la pregunta. La elegibilidad depende de grammar_lessons.
     */
    foreach ($this->lessons($level) as $number => $lesson) {

        foreach ($lesson['questions'] as $question) {
            if (!is_array($question)) {
                continue;
            }

            /*
             * 1. Determinar las lecciones gramaticales requeridas.
             *
             * Si grammar_lessons no existe, asumimos que el
             * ejercicio pertenece exclusivamente a su archivo.
             */
            if (!array_key_exists('grammar_lessons', $question)) {
                $grammarLessons = [$number];
            } else {
                $rawGrammarLessons = $question['grammar_lessons'];

                // La metadata explícita debe ser un array no vacío.
                if (
                    !is_array($rawGrammarLessons)
                    || empty($rawGrammarLessons)
                ) {
                    continue;
                }

                $grammarLessons = [];
                $validGrammarLessons = true;

                foreach ($rawGrammarLessons as $grammarLesson) {
                    $validNumber = is_int($grammarLesson)
                        || (
                            is_string($grammarLesson)
                            && ctype_digit($grammarLesson)
                        );

                    if (!$validNumber) {
                        $validGrammarLessons = false;
                        break;
                    }

                    $grammarLesson = (int) $grammarLesson;

                    if ($grammarLesson < 1) {
                        $validGrammarLessons = false;
                        break;
                    }

                    $grammarLessons[] = $grammarLesson;
                }

                // No aceptar requisitos gramaticales incorrectos.
                if (!$validGrammarLessons || empty($grammarLessons)) {
                    continue;
                }
            }

            $grammarLessons = array_values(
                array_unique($grammarLessons)
            );

            sort($grammarLessons);

            /*
             * 2. Comprobar que el usuario seleccionó TODAS
             * las lecciones que necesita el ejercicio.
             *
             * Ejemplo:
             * Requisitos [1, 2] -> selección [1, 2, 3]: válido.
             * Requisitos [1, 2] -> selección [1]: no válido.
             */
            $eligible = true;

            foreach ($grammarLessons as $requiredLesson) {
                if (!isset($selectedLessons[$requiredLesson])) {
                    $eligible = false;
                    break;
                }
            }

            if (!$eligible) {
                continue;
            }

            /*
             * 3. Filtrar por modalidad.
             */
            $type = $question['type'] ?? 'multiple_choice';

            if (
                !$includeAllTypes
                && !in_array($type, $types, true)
            ) {
                continue;
            }

            /*
             * 4. Filtrar por dificultad.
             */
            $questionDifficulty = $question['difficulty']
                ?? 'basic';

            if (
                $difficulty !== 'mixed'
                && $questionDifficulty !== $difficulty
            ) {
                continue;
            }

            /*
             * 5. Asignar metadatos sin confundir:
             *
             * lesson_number = archivo físico de origen.
             * grammar_lessons = reglas/lecciones requeridas.
             */
            $question['type'] = $type;
            $question['difficulty'] = $questionDifficulty;

            $question['lesson_number'] = $number;
            $question['lesson_title'] = $lesson['title'];
            $question['level'] = $level;

            $question['grammar_lessons'] = $grammarLessons;

            /*
             * 6. Normalizar la pregunta y asociar vocabulario.
             */
            $question = $this->normalizeQuestion($question);

            $question = $this->attachVocabulary(
                $question,
                $level
            );

            $questions[] = $question;
        }
    }

    return $questions;
}


    /**
     * Completa la estructura de una pregunta sin eliminar
     * los campos originales del archivo de la lección.
     */
    protected function normalizeQuestion(array $question): array
    {
        $type = $question['type'] ?? 'multiple_choice';

        $question['objective'] = $question['objective']
            ?? $this->resolveObjective($type);

        /*
         * Si el ejercicio define explícitamente su interacción,
         * respetamos esa configuración.
         *
         * Si no la define, utilizamos el mapa de compatibilidad
         * con las nueve modalidades actuales.
         */
        $question['interaction'] = $question['interaction']
            ?? $this->resolveInteraction($type);

        $question['content'] = $this->buildContent(
            $question,
            $type
        );

        $question['pinyin'] = array_merge(
            [
                'value' => null,
                'required' => false,
                'tolerance' => 'none',
            ],
            is_array($question['pinyin'] ?? null)
                ? $question['pinyin']
                : []
        );

        $question['presentation'] = array_merge(
            [
                'show_pinyin' => null,
                'show_meaning' => null,
            ],
            is_array($question['presentation'] ?? null)
                ? $question['presentation']
                : []
        );

        $question['input'] = array_merge(
            [
                'modes' => [
                    'mouse',
                    'keyboard',
                    'touch',
                ],
            ],
            is_array($question['input'] ?? null)
                ? $question['input']
                : []
        );

        $question['hint'] = $question['hint'] ?? null;

        $question['type_label'] = $question['type_label']
            ?? (self::TYPES[$type] ?? 'Ejercicio');

        return $question;
    }

    /**
     * Relaciona una modalidad con su objetivo pedagógico.
     */
    protected function resolveObjective(string $type): string
    {
        return match ($type) {
            'translation' => 'translation',
            'dialogue' => 'communication',
            'comprehension' => 'comprehension',
            'error_correction' => 'correction',
            'particle_choice' => 'grammar_discrimination',

            'reorder',
            'sentence_building' => 'sentence_construction',

            'fill_blank' => 'grammar_production',
            'multiple_choice' => 'grammar_recognition',

            default => 'grammar',
        };
    }

    /**
     * Interacción predeterminada para las modalidades actuales.
     *
     * Las preguntas pueden sobrescribir este valor mediante
     * el campo "interaction" de su propio archivo.
     */
    protected function resolveInteraction(string $type): string
    {
        return match ($type) {
            'multiple_choice',
            'particle_choice' => 'single_choice',

            'fill_blank',
            'translation',
            'error_correction',
            'dialogue',
            'comprehension' => 'short_answer',

            'reorder',
            'sentence_building' => 'reorder',

            default => 'short_answer',
        };
    }

    /**
     * Construye el contenido normalizado.
     *
     * Conserva el contenido que ya exista y permite incorporar
     * nuevos campos sin modificar la estructura de cada vista
     * para cada nueva modalidad.
     */
    protected function buildContent(
        array $question,
        string $type
    ): array {
        $content = is_array($question['content'] ?? null)
            ? $question['content']
            : [];

        $contentFields = [
            'prompt',
            'instruction',
            'context',
            'passage',
            'statement',
            'question',
            'dialogue',
            'options',
            'choices',
            'tokens',
            'pairs',
            'blanks',
            'segments',
        ];

        foreach ($contentFields as $field) {
            if (
                array_key_exists($field, $question)
                && !array_key_exists($field, $content)
            ) {
                $content[$field] = $question[$field];
            }
        }

        $content['prompt'] = $content['prompt']
            ?? $question['prompt']
            ?? '';

        if (isset($content['options']) && is_array($content['options'])) {
            $content['options'] = array_values($content['options']);
        }

        if (isset($content['tokens']) && is_array($content['tokens'])) {
            $content['tokens'] = array_values($content['tokens']);
        }

        return $content;
    }

    /**
     * Asocia los datos oficiales de vocabulario a una pregunta.
     *
     * Un nivel puede utilizar vocabulario de su propio nivel
     * y de los niveles anteriores.
     *
     * HSK1: vocabulario HSK1.
     * HSK2: vocabulario HSK1 + HSK2.
     * HSK3: vocabulario HSK1 + HSK2 + HSK3.
     */
    protected function attachVocabulary(
        array $question,
        int $level
    ): array {
        $hanziList = $question['vocabulary'] ?? [];

        if (!is_array($hanziList) || empty($hanziList)) {
            $question['vocabulary_data'] = [];

            return $question;
        }

        $vocabulary = Vocabulary::query()
            ->whereIn('hanzi', $hanziList)
            ->where('source_level', '<=', $level)
            ->where('syllabus_version', 'HSK3.0-2025')
            ->get();

        $question['vocabulary_data'] = $vocabulary
            ->map(function (Vocabulary $word) {
                return [
                    'hanzi' => $word->hanzi,
                    'pinyin' => $word->pinyin,
                    'pinyin_normalized' => $word->pinyin_normalized,
                    'tones' => $word->tones,
                    'meaning_es' => $word->meaning_es,
                    'meaning_en' => $word->meaning_en,
                    'part_of_speech' => $word->part_of_speech,
                    'example_chinese' => $word->example_chinese,
                    'example_pinyin' => $word->example_pinyin,
                    'example_spanish' => $word->example_spanish,
                    'syllabus_number' => $word->syllabus_number,
                    'source_level' => $word->source_level,
                ];
            })
            ->values()
            ->all();

        return $question;
    }

    /**
     * Devuelve las modalidades disponibles.
     */
    public function availableTypes(): array
    {
        return self::TYPES;
    }

    /**
     * Devuelve únicamente las interacciones que ya tienen soporte.
     */
    public function availableInteractions(): array
    {
        return self::INTERACTIONS;
    }
}
