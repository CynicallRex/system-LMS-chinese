<?php

namespace App\Services\HSK\Evaluators;

use Illuminate\Validation\ValidationException;

class ReorderEvaluator
{
    /**
     * Evalúa una oración construida mediante fichas.
     */
    public function evaluate(
        array $question,
        string|array $answer
    ): array {
        if (!is_array($answer)) {
            throw ValidationException::withMessages([
                'answer' => 'Esta actividad requiere ordenar las fichas.',
            ]);
        }

        $tokens = $question['tokens'] ?? [];

        if (!is_array($tokens) || empty($tokens)) {
            throw ValidationException::withMessages([
                'answer' => 'La pregunta no tiene fichas configuradas.',
            ]);
        }

        $sourceTokens = $this->validateTokens($tokens);
        $submittedTokens = $this->validateTokens($answer);

        /*
         * Todas las fichas originales deben utilizarse
         * exactamente una vez.
         */
        if (!$this->sameTokens(
            $sourceTokens,
            $submittedTokens
        )) {
            return $this->result(
                $question,
                $answer,
                false
            );
        }

        $submittedSentence = implode(
            '',
            $submittedTokens
        );

        $acceptedAnswers = $question['accepted']
            ?? [$question['answer'] ?? ''];

        if (!is_array($acceptedAnswers)) {
            $acceptedAnswers = [$acceptedAnswers];
        }

        $accepted = array_values(
            array_filter(
                array_map(
                    fn ($value) => is_scalar($value)
                        ? $this->normalizeSentence((string) $value)
                        : '',
                    $acceptedAnswers
                ),
                fn ($value) => $value !== ''
            )
        );

        $normalizedSentence = $this->normalizeSentence(
            $submittedSentence
        );

        $correct = $normalizedSentence !== ''
            && in_array(
                $normalizedSentence,
                $accepted,
                true
            );

        return $this->result(
            $question,
            $answer,
            $correct
        );
    }

    /**
     * Comprueba que las fichas sean válidas.
     */
    private function validateTokens(array $tokens): array
    {
        foreach ($tokens as $token) {
            if (
                !is_string($token)
                || trim($token) === ''
            ) {
                throw ValidationException::withMessages([
                    'answer' => 'La respuesta contiene fichas no válidas.',
                ]);
            }
        }

        return array_values(
            array_map(
                fn ($token) => $this->normalizeUnicode($token),
                $tokens
            )
        );
    }

    /**
     * Comprueba que ambas listas contengan exactamente
     * las mismas fichas, incluyendo las repetidas.
     */
    private function sameTokens(
        array $source,
        array $submitted
    ): bool {
        if (count($source) !== count($submitted)) {
            return false;
        }

        sort($source, SORT_STRING);
        sort($submitted, SORT_STRING);

        return $source === $submitted;
    }

    /**
     * Normaliza Unicode y puntuación final.
     *
     * No elimina tonos del pinyin ni modifica caracteres chinos.
     */
    private function normalizeSentence(string $value): string
    {
        $value = $this->normalizeUnicode(
            trim($value)
        );

        return preg_replace(
            '/[。！？!?.,，；;：:]+$/u',
            '',
            $value
        ) ?? $value;
    }

    /**
     * Normalización Unicode canónica.
     */
    private function normalizeUnicode(string $value): string
    {
        if (class_exists(\Normalizer::class)) {
            $value = \Normalizer::normalize(
                $value,
                \Normalizer::FORM_C
            ) ?: $value;
        }

        return $value;
    }

    /**
     * Construye un resultado uniforme.
     */
    private function result(
        array $question,
        string|array $submitted,
        bool $correct
    ): array {
        return [
            'correct' => $correct,
            'submitted' => $submitted,
            'correct_answer' => $question['answer'] ?? '',
            'accepted_answers' => $question['accepted']
                ?? [$question['answer'] ?? ''],
            'explanation' => $question['explanation'] ?? '',
            'rule' => $question['rule'] ?? '',
            'type' => $question['type'] ?? null,
            'type_label' => $question['type_label'] ?? null,
            'interaction' => $question['interaction'] ?? 'reorder',
            'lesson_number' => $question['lesson_number'] ?? null,
            'lesson_title' => $question['lesson_title'] ?? null,
        ];
    }
}