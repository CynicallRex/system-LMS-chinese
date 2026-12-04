<?php

namespace App\Services\HSK\Evaluators;

class ChoiceEvaluator
{
    /**
     * Evalúa una pregunta de selección única.
     */
    public function evaluate(
        array $question,
        string|array $answer
    ): array {
        $submitted = is_array($answer)
            ? ''
            : $this->normalize($answer);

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
            array_unique(
                array_filter(
                    array_map(
                        fn ($value) => $this->normalize(
                            (string) $value
                        ),
                        $acceptedAnswers
                    ),
                    fn ($value) => $value !== ''
                )
            )
        );

        $correct = $submitted !== ''
            && in_array(
                $submitted,
                $accepted,
                true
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
                ?? 'single_choice',
            'lesson_number' => $question['lesson_number'] ?? null,
            'lesson_title' => $question['lesson_title'] ?? null,
        ];
    }

    /**
     * Normalización moderada de la opción seleccionada.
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

        $value = mb_strtolower(
            $value,
            'UTF-8'
        );

        $value = preg_replace(
            '/[\s\p{P}]+/u',
            '',
            $value
        );

        return $value ?? '';
    }
}