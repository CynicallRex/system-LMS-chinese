<?php

namespace App\Services\HSK;

class ExerciseSelector
{
    /**
     * Distribución de dificultad mixta.
     */
    private const MIXED_WEIGHTS = [
        'basic' => 30,
        'intermediate' => 40,
        'hard' => 30,
    ];

    /**
     * Selecciona ejercicios respetando la dificultad solicitada.
     */
    public function select(
        array $questions,
        int $count,
        string $difficulty = 'mixed'
    ): array {
        if (empty($questions)) {
            return [];
        }

        $count = max(
            1,
            min($count, count($questions))
        );

        if ($difficulty !== 'mixed') {
            $filtered = array_values(
                array_filter(
                    $questions,
                    fn ($question) => (
                        $question['difficulty'] ?? 'basic'
                    ) === $difficulty
                )
            );

            shuffle($filtered);

            return array_slice(
                $filtered,
                0,
                min($count, count($filtered))
            );
        }

        return $this->selectMixed(
            $questions,
            $count
        );
    }

    /**
     * Selección ponderada para dificultad mixta.
     */
    protected function selectMixed(
        array $questions,
        int $count
    ): array {
        $groups = [
            'basic' => [],
            'intermediate' => [],
            'hard' => [],
        ];

        foreach ($questions as $question) {
            $difficulty = $question['difficulty']
                ?? 'basic';

            if (isset($groups[$difficulty])) {
                $groups[$difficulty][] = $question;
            }
        }

        foreach ($groups as &$group) {
            shuffle($group);
        }

        unset($group);

        /*
         * Si no hay preguntas válidas para la dificultad,
         * no intentamos inventar ni transformar ejercicios.
         */
        $availableTotal = array_sum(
            array_map('count', $groups)
        );

        if ($availableTotal === 0) {
            return [];
        }

        $count = min(
            $count,
            $availableTotal
        );

        /*
         * Calculamos la distribución ideal.
         */
        $target = $this->calculateTargets(
            $count
        );

        /*
         * Primera distribución: respetar los porcentajes
         * siempre que existan suficientes ejercicios.
         */
        $selected = [];
        $usedByDifficulty = [];

        foreach ($groups as $difficulty => $group) {
            $take = min(
                $target[$difficulty],
                count($group)
            );

            $selected = array_merge(
                $selected,
                array_slice($group, 0, $take)
            );

            $usedByDifficulty[$difficulty] = $take;
        }

        /*
         * Redistribuimos las plazas faltantes.
         *
         * Se prioriza la dificultad que tenga mayor diferencia
         * entre su proporción objetivo y su cantidad seleccionada.
         */
        $remaining = $count - count($selected);

        while ($remaining > 0) {
            $bestDifficulty = null;
            $bestNeed = -1;

            foreach (self::MIXED_WEIGHTS as $difficulty => $weight) {
                $available = count($groups[$difficulty])
                    - ($usedByDifficulty[$difficulty] ?? 0);

                if ($available <= 0) {
                    continue;
                }

                $ideal = $count * ($weight / 100);

                $selectedCount = $usedByDifficulty[$difficulty]
                    ?? 0;

                $need = $ideal - $selectedCount;

                if ($need > $bestNeed) {
                    $bestNeed = $need;
                    $bestDifficulty = $difficulty;
                }
            }

            /*
             * Protección adicional: si por alguna razón
             * no encontramos grupo disponible, terminamos.
             */
            if ($bestDifficulty === null) {
                break;
            }

            $position = $usedByDifficulty[$bestDifficulty]
                ?? 0;

            $selected[] = $groups[$bestDifficulty][$position];

            $usedByDifficulty[$bestDifficulty] =
                $position + 1;

            $remaining--;
        }

        shuffle($selected);

        return array_slice(
            $selected,
            0,
            $count
        );
    }

    /**
     * Calcula cantidades objetivo sin perder ejercicios
     * por redondeos.
     */
    private function calculateTargets(
        int $count
    ): array {
        $targets = [];
        $remainders = [];

        foreach (self::MIXED_WEIGHTS as $difficulty => $weight) {
            $exact = $count * ($weight / 100);

            $targets[$difficulty] = (int) floor($exact);

            $remainders[$difficulty] = $exact
                - $targets[$difficulty];
        }

        $remaining = $count - array_sum($targets);

        /*
         * Los decimales más grandes reciben las plazas
         * restantes para aproximarse mejor a los porcentajes.
         */
        arsort($remainders);

        foreach (array_keys($remainders) as $difficulty) {
            if ($remaining <= 0) {
                break;
            }

            $targets[$difficulty]++;
            $remaining--;
        }

        return $targets;
    }
}