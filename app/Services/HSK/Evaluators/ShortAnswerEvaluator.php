<?php

namespace App\Services\HSK\Evaluators;

use Illuminate\Support\Str;

class ShortAnswerEvaluator
{
    /**
     * Evalúa una respuesta escrita.
     */
    public function evaluate(
        array $question,
        string $answer
    ): array {
        $submitted = $this->normalize($answer);

        $acceptedAnswers = $question['accepted']
            ?? [$question['answer'] ?? ''];

        if (!is_array($acceptedAnswers)) {
            $acceptedAnswers = [$acceptedAnswers];
        }

        $acceptedAnswers = array_values(
            array_filter(
                $acceptedAnswers,
                fn ($value) => is_scalar($value)
                    && trim((string) $value) !== ''
            )
        );

        $accepted = array_values(
            array_filter(
                array_map(
                    fn ($value) => $this->normalize(
                        (string) $value
                    ),
                    $acceptedAnswers
                ),
                fn ($value) => $value !== ''
            )
        );

        /*
         * Una respuesta vacía nunca puede ser correcta.
         */
        $correct = $submitted !== ''
            && (
                in_array($submitted, $accepted, true)
                || $this->matchesPinyinTolerance(
                    $submitted,
                    $accepted,
                    $question
                )
            );

        return [
            'correct' => $correct,
            'submitted' => $answer,
            'correct_answer' => $question['answer'] ?? '',
            'accepted_answers' => $acceptedAnswers,
            'explanation' => $question['explanation'] ?? '',
            'rule' => $question['rule'] ?? '',
            'type' => $question['type'] ?? null,
            'type_label' => $question['type_label'] ?? null,
            'interaction' => $question['interaction']
                ?? 'short_answer',
            'lesson_number' => $question['lesson_number'] ?? null,
            'lesson_title' => $question['lesson_title'] ?? null,
        ];
    }

    /**
     * Comprueba si se permite una variante de escritura
     * para ejercicios cuyo objetivo sea el pinyin.
     */
    private function matchesPinyinTolerance(
        string $submitted,
        array $accepted,
        array $question
    ): bool {
        if (!$this->isPinyinQuestion($question)) {
            return false;
        }

        $tolerance = $question['presentation']['pinyin']['tolerance']
            ?? null;

        if (!is_array($tolerance)) {
            return false;
        }

        $allowUnaccented = (bool) (
            $tolerance['allow_unaccented'] ?? false
        );

        $allowToneNumbers = (bool) (
            $tolerance['allow_tone_numbers'] ?? false
        );

        if (!$allowUnaccented && !$allowToneNumbers) {
            return false;
        }

        $submittedVariants = $this->pinyinVariants(
            $submitted,
            $tolerance
        );

        foreach ($accepted as $acceptedAnswer) {
            $acceptedVariants = $this->pinyinVariants(
                $acceptedAnswer,
                $tolerance
            );

            foreach ($submittedVariants as $submittedVariant) {
                if (in_array(
                    $submittedVariant,
                    $acceptedVariants,
                    true
                )) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Identifica ejercicios que requieren escribir o reconocer pinyin.
     */
    private function isPinyinQuestion(array $question): bool
    {
        $objective = strtolower(
            (string) ($question['objective'] ?? '')
        );

        $pinyinObjectives = [
            'pinyin',
            'identify_pinyin',
            'write_pinyin',
            'pinyin_identification',
        ];

        return in_array(
            $objective,
            $pinyinObjectives,
            true
        ) || (bool) (
            $question['pinyin']['required']
            ?? $question['pinyin_required']
            ?? false
        );
    }

    /**
     * Genera variantes permitidas sin eliminar tonos
     * salvo autorización explícita.
     */
    private function pinyinVariants(
        string $value,
        array $tolerance
    ): array {
        $variants = [$value];

        if ($tolerance['allow_unaccented'] ?? false) {
            $withoutTones = $this->removePinyinTones($value);

            if ($withoutTones !== '') {
                $variants[] = $withoutTones;
            }
        }

        if ($tolerance['allow_tone_numbers'] ?? false) {
            $toneNumbers = $this->convertToneMarksToNumbers($value);

            if ($toneNumbers !== '') {
                $variants[] = $toneNumbers;
            }
        }

        return array_values(array_unique($variants));
    }

    /**
     * Elimina únicamente los tonos gráficos del pinyin.
     */
    private function removePinyinTones(string $value): string
    {
        $toneMap = [
            'ā' => 'a', 'á' => 'a', 'ǎ' => 'a', 'à' => 'a',
            'ē' => 'e', 'é' => 'e', 'ě' => 'e', 'è' => 'e',
            'ī' => 'i', 'í' => 'i', 'ǐ' => 'i', 'ì' => 'i',
            'ō' => 'o', 'ó' => 'o', 'ǒ' => 'o', 'ò' => 'o',
            'ū' => 'u', 'ú' => 'u', 'ǔ' => 'u', 'ù' => 'u',
            'ǖ' => 'ü', 'ǘ' => 'ü', 'ǚ' => 'ü', 'ǜ' => 'ü',
        ];

        return strtr($value, $toneMap);
    }

    /**
     * Convierte tonos gráficos a números.
     *
     * Ejemplos:
     * wǒ -> wo3
     * nǐ -> ni3
     * hǎo -> hao3
     */
    private function convertToneMarksToNumbers(
        string $value
    ): string {
        $toneMap = [
            'ā' => 'a1', 'á' => 'a2', 'ǎ' => 'a3', 'à' => 'a4',
            'ē' => 'e1', 'é' => 'e2', 'ě' => 'e3', 'è' => 'e4',
            'ī' => 'i1', 'í' => 'i2', 'ǐ' => 'i3', 'ì' => 'i4',
            'ō' => 'o1', 'ó' => 'o2', 'ǒ' => 'o3', 'ò' => 'o4',
            'ū' => 'u1', 'ú' => 'u2', 'ǔ' => 'u3', 'ù' => 'u4',
            'ǖ' => 'ü1', 'ǘ' => 'ü2', 'ǚ' => 'ü3', 'ǜ' => 'ü4',
        ];

        return strtr($value, $toneMap);
    }

    /**
     * Normalización moderada.
     *
     * Ignora diferencias de formato, pero conserva los tonos.
     */
    private function normalize(string $value): string
    {
        $value = trim($value);

        if (class_exists(\Normalizer::class)) {
            $value = \Normalizer::normalize(
                $value,
                \Normalizer::FORM_C
            ) ?: $value;
        }

        $value = Str::lower($value);

        $value = preg_replace(
            '/[\s\p{P}]+/u',
            '',
            $value
        );

        return $value ?? '';
    }
}
