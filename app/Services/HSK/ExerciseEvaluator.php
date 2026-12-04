<?php

namespace App\Services\HSK;

use App\Services\HSK\Evaluators\ChoiceEvaluator;
use App\Services\HSK\Evaluators\ReorderEvaluator;
use App\Services\HSK\Evaluators\ShortAnswerEvaluator;
use Illuminate\Validation\ValidationException;

class ExerciseEvaluator
{
    public function __construct(
        private ShortAnswerEvaluator $shortAnswerEvaluator,
        private ChoiceEvaluator $choiceEvaluator,
        private ReorderEvaluator $reorderEvaluator
    ) {}

    /**
     * Evalúa una respuesta utilizando el evaluador
     * correspondiente a la interacción del ejercicio.
     */
    public function evaluate(
        array $question,
        string|array $answer
    ): array {
        $interaction = $question['interaction']
            ?? 'short_answer';

        $result = match ($interaction) {
            'short_answer' => $this->evaluateShortAnswer(
                $question,
                $answer
            ),

            'single_choice' => $this->evaluateChoice(
                $question,
                $answer
            ),

            'reorder' => $this->evaluateReorder(
                $question,
                $answer
            ),

            default => throw ValidationException::withMessages([
                'answer' => sprintf(
                    'La interacción "%s" todavía no tiene un evaluador implementado.',
                    $interaction
                ),
            ]),
        };

        return $this->completeResult(
            $result,
            $question,
            $interaction
        );
    }

    /**
     * Evalúa respuestas de texto libre.
     */
    private function evaluateShortAnswer(
        array $question,
        string|array $answer
    ): array {
        if (is_array($answer)) {
            throw ValidationException::withMessages([
                'answer' => 'Esta pregunta requiere una respuesta escrita.',
            ]);
        }

        return $this->shortAnswerEvaluator->evaluate(
            $question,
            $answer
        );
    }

    /**
     * Evalúa preguntas de selección única.
     */
    private function evaluateChoice(
        array $question,
        string|array $answer
    ): array {
        if (is_array($answer)) {
            throw ValidationException::withMessages([
                'answer' => 'Esta pregunta requiere seleccionar una sola opción.',
            ]);
        }

        return $this->choiceEvaluator->evaluate(
            $question,
            $answer
        );
    }

    /**
     * Evalúa ejercicios donde el usuario debe ordenar elementos.
     */
    private function evaluateReorder(
        array $question,
        string|array $answer
    ): array {
        if (!is_array($answer)) {
            throw ValidationException::withMessages([
                'answer' => 'Esta pregunta requiere ordenar los elementos.',
            ]);
        }

        return $this->reorderEvaluator->evaluate(
            $question,
            $answer
        );
    }

    /**
     * Completa el resultado con información común del ejercicio.
     *
     * Los evaluadores especializados son responsables de determinar
     * si la respuesta es correcta y de devolver sus datos específicos.
     * Este método garantiza que el resultado final tenga una estructura
     * uniforme para el motor y las vistas.
     */
    private function completeResult(
        array $result,
        array $question,
        string $interaction
    ): array {
        $result['correct'] = (bool) (
            $result['correct'] ?? false
        );

        $result['submitted'] ??= null;

        $result['correct_answer'] ??= (
            $question['answer']
            ?? $question['correct_answer']
            ?? ''
        );

        $result['accepted_answers'] ??= (
            $question['accepted']
            ?? [
                $question['answer']
                ?? $question['correct_answer']
                ?? '',
            ]
        );

        if (!is_array($result['accepted_answers'])) {
            $result['accepted_answers'] = [
                $result['accepted_answers'],
            ];
        }

        $result['explanation'] ??= (
            $question['explanation']
            ?? ''
        );

        $result['rule'] ??= (
            $question['rule']
            ?? ''
        );

        $result['type'] ??= (
            $question['type']
            ?? null
        );

        $result['type_label'] ??= (
            $question['type_label']
            ?? $this->typeLabel($interaction)
        );

        $result['interaction'] ??= $interaction;

        $result['lesson_number'] ??= (
            $question['lesson_number']
            ?? null
        );

        $result['lesson_title'] ??= (
            $question['lesson_title']
            ?? null
        );

        $result['question_id'] ??= (
            $question['id']
            ?? null
        );

        return $result;
    }

    /**
     * Etiquetas de respaldo para interacciones conocidas.
     */
    private function typeLabel(string $interaction): string
    {
        return match ($interaction) {
            'single_choice' => 'Selección única',
            'short_answer' => 'Respuesta escrita',
            'reorder' => 'Ordenar palabras',
            default => $interaction,
        };
    }
}