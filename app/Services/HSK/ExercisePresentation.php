<?php

namespace App\Services\HSK;

class ExercisePresentation
{
    /**
     * Prepara las ayudas lingüísticas de una pregunta
     * según su dificultad y objetivo pedagógico.
     */
    public function prepare(
        array $question,
        string $difficulty
    ): array {
        $difficulty = in_array(
            $difficulty,
            ['basic', 'intermediate', 'hard'],
            true
        ) ? $difficulty : 'basic';

        $config = is_array($question['presentation'] ?? null)
            ? $question['presentation']
            : [];

        $pinyinObjective = $this->isPinyinObjective($question);
        $meaningObjective = $this->isMeaningObjective($question);

        /*
         * Valores predeterminados según la dificultad.
         *
         * Básica: muestra pinyin antes de responder.
         * Intermedia y difícil: no muestra pinyin antes.
         * Mixta: el motor debe enviar la dificultad real
         * de cada pregunta, no la etiqueta "mixed".
         */
        $defaultPinyinBefore = $difficulty === 'basic';
        $defaultMeaningBefore = true;

        $showPinyinBefore = $this->resolveBoolean(
            $config,
            'show_pinyin_before_answer',
            'show_pinyin',
            $defaultPinyinBefore
        );

        $showMeaningBefore = $this->resolveBoolean(
            $config,
            'show_meaning_before_answer',
            'show_meaning',
            $defaultMeaningBefore
        );

        $showPinyinAfter = $this->resolveBoolean(
            $config,
            'show_pinyin_after_answer',
            null,
            true
        );

        $showMeaningAfter = $this->resolveBoolean(
            $config,
            'show_meaning_after_answer',
            null,
            true
        );

        /*
         * Nunca revelar anticipadamente aquello que
         * constituye el objetivo de la pregunta.
         *
         * Esta protección tiene prioridad incluso si
         * la configuración del ejercicio lo solicita.
         */
        if ($pinyinObjective) {
            $showPinyinBefore = false;
        }

        if ($meaningObjective) {
            $showMeaningBefore = false;
        }

        /*
         * Información de pinyin compatible con
         * ShortAnswerEvaluator.
         */
        $question['presentation'] = array_merge(
            $config,
            [
                'difficulty' => $difficulty,

                'show_pinyin_before_answer' => $showPinyinBefore,
                'show_pinyin_after_answer' => $showPinyinAfter,

                'show_meaning_before_answer' => $showMeaningBefore,
                'show_meaning_after_answer' => $showMeaningAfter,

                'pinyin' => [
                    'required' => $this->isPinyinRequired($question),
                    'tolerance' => $this->pinyinTolerance($question),
                ],
            ]
        );

        return $question;
    }

    /**
     * Resuelve una configuración explícita o su valor predeterminado.
     */
    protected function resolveBoolean(
        array $config,
        string $key,
        ?string $legacyKey,
        bool $default
    ): bool {
        if (array_key_exists($key, $config)) {
            return (bool) $config[$key];
        }

        if (
            $legacyKey !== null
            && array_key_exists($legacyKey, $config)
            && $config[$legacyKey] !== null
        ) {
            return (bool) $config[$legacyKey];
        }

        return $default;
    }

    /**
     * Identifica ejercicios cuyo objetivo es el pinyin.
     */
    protected function isPinyinObjective(array $question): bool
    {
        $objective = strtolower(
            (string) ($question['objective'] ?? '')
        );

        return in_array($objective, [
            'pinyin',
            'identify_pinyin',
            'write_pinyin',
            'pinyin_identification',
        ], true);
    }

    /**
     * Identifica ejercicios cuyo objetivo es el significado.
     */
    protected function isMeaningObjective(array $question): bool
    {
        if (($question['type'] ?? '') === 'translation') {
            return true;
        }

        $objective = strtolower(
            (string) ($question['objective'] ?? '')
        );

        return in_array($objective, [
            'meaning',
            'translation',
            'identify_meaning',
            'meaning_identification',
        ], true);
    }

    /**
     * Comprueba si el pinyin forma parte de la respuesta requerida.
     */
    protected function isPinyinRequired(array $question): bool
    {
        return (bool) (
            $question['pinyin']['required']
            ?? $question['pinyin_required']
            ?? false
        );
    }

    /**
     * Convierte la tolerancia del banco a la estructura
     * que utiliza ShortAnswerEvaluator.
     *
     * Valores admitidos:
     * - none
     * - unaccented
     * - tone_numbers
     * - both
     *
     * También admite una configuración mediante array.
     */
    protected function pinyinTolerance(array $question): array
    {
        $tolerance = $question['pinyin']['tolerance'] ?? 'none';

        if (is_array($tolerance)) {
            return [
                'allow_unaccented' => (bool) (
                    $tolerance['allow_unaccented'] ?? false
                ),
                'allow_tone_numbers' => (bool) (
                    $tolerance['allow_tone_numbers'] ?? false
                ),
            ];
        }

        $tolerance = strtolower(trim((string) $tolerance));

        return [
            'allow_unaccented' => in_array(
                $tolerance,
                ['unaccented', 'both'],
                true
            ),

            'allow_tone_numbers' => in_array(
                $tolerance,
                ['tone_numbers', 'both'],
                true
            ),
        ];
    }
}
