<?php

namespace App\Http\Controllers;

use App\Services\HSK\ExerciseBank;
use App\Services\HSK\ExerciseEngine;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GrammarExerciseController extends Controller
{
    public function __construct(
        private ExerciseBank $bank,
        private ExerciseEngine $engine
    ) {}

    /**
     * Página de configuración de los ejercicios.
     */
    public function index()
    {
        $lessons = $this->bank->lessons(1);

        return view('grammar-exercises.index', [
            'lessons' => $lessons,

            /*
             * Las 9 modalidades reales.
             *
             * "Todas" se maneja únicamente desde la interfaz
             * y no forma parte del banco de ejercicios.
             */
            'types' => $this->bank->availableTypes(),

            /*
             * Las 4 dificultades oficiales.
             */
            'difficulties' => ExerciseEngine::DIFFICULTIES,

            /*
             * Cantidad total de ejercicios disponibles
             * en las lecciones actualmente publicadas.
             */
            'totalQuestions' => collect($lessons)->sum(
                fn ($lesson) => count($lesson['questions'] ?? [])
            ),
        ]);
    }

    /**
     * Inicia una nueva sesión de ejercicios.
     */
    public function start(Request $request)
    {
        $availableTypes = array_keys(
            $this->bank->availableTypes()
        );

        $data = $request->validate([
            /*
             * Por ahora únicamente HSK1,
             * lecciones 1–5.
             */
            'lessons' => [
                'required',
                'array',
                'min:1',
            ],

            'lessons.*' => [
                'integer',
                'between:1,5',
            ],

            /*
             * El usuario puede seleccionar:
             *
             * - all
             * - una modalidad
             * - varias modalidades
             *
             * "all" se interpreta posteriormente
             * dentro de ExerciseEngine.
             */
            'types' => [
                'required',
                'array',
                'min:1',
            ],

            'types.*' => [
                'string',
                Rule::in([
                    'all',
                    ...$availableTypes,
                ]),
            ],

            /*
             * Las cuatro dificultades:
             *
             * basic
             * intermediate
             * hard
             * mixed
             */
            'difficulty' => [
                'required',
                Rule::in(
                    array_keys(
                        ExerciseEngine::DIFFICULTIES
                    )
                ),
            ],

            /*
             * Cantidad solicitada.
             */
            'count' => [
                'required',
                'integer',
                'between:1,100',
            ],
        ]);

        /*
         * Normalizamos las selecciones antes de entregarlas
         * al Engine.
         *
         * Esto evita duplicados si una interfaz o petición
         * externa envía el mismo valor varias veces.
         */
        $data['lessons'] = array_values(
            array_unique(
                array_map(
                    'intval',
                    $data['lessons']
                )
            )
        );

        $data['types'] = array_values(
            array_unique(
                $data['types']
            )
        );

        /*
         * ExerciseEngine realiza la selección real de preguntas
         * y guarda la sesión.
         */
        $this->engine->start($data);

        return redirect()->route(
            'grammar-exercises.practice'
        );
    }

    /**
     * Muestra la pregunta actual.
     */
    public function practice()
    {
        $session = session(
            ExerciseEngine::SESSION_KEY
        );

        /*
         * No existe una sesión válida.
         */
        abort_unless(
            is_array($session),
            404
        );

        $current = (int) (
            $session['current'] ?? 0
        );

        /*
         * La sesión debe contener preguntas.
         */
        abort_unless(
            isset($session['questions'])
            && is_array($session['questions']),
            404
        );

        /*
         * La posición actual debe apuntar
         * a una pregunta existente.
         */
        abort_unless(
            isset($session['questions'][$current]),
            404
        );

        $question = $session['questions'][$current];

        /*
         * Si la pregunta ya fue respondida, mostramos
         * el feedback guardado en lugar de permitir
         * una segunda respuesta.
         */
        $answer = $session['answers'][$current] ?? null;

        return view(
            'grammar-exercises.practice',
            [
                'session' => $session,
                'question' => $question,
                'answer' => $answer,
            ]
        );
    }

    /**
     * Procesa la respuesta del estudiante.
     */
    public function answer(Request $request)
    {
        $session = session(
            ExerciseEngine::SESSION_KEY
        );

        /*
         * Sin sesión no existe una práctica activa.
         */
        abort_unless(
            is_array($session),
            404
        );

        $current = (int) (
            $session['current'] ?? 0
        );

        /*
         * La pregunta actual debe existir.
         */
        abort_unless(
            isset($session['questions'][$current]),
            404
        );

        /*
         * No permitimos enviar nuevamente una pregunta
         * que ya tiene una respuesta registrada.
         */
        abort_unless(
            !isset($session['answers'][$current]),
            409
        );

        $question = $session['questions'][$current];

        $interaction = $question['interaction'] ?? '';

        /*
         * REORDER
         *
         * Estas preguntas utilizan varios elementos
         * enviados como answer[].
         */
        if ($interaction === 'reorder') {

            $data = $request->validate([
                'answer' => [
                    'required',
                    'array',
                    'min:1',
                    'max:100',
                ],

                'answer.*' => [
                    'required',
                    'string',
                    'max:100',
                ],
            ]);

        } else {

            /*
             * Todas las demás interacciones activas
             * utilizan actualmente una respuesta simple.
             *
             * Esto incluye:
             *
             * - single_choice
             * - short_answer
             */
            $data = $request->validate([
                'answer' => [
                    'required',
                    'string',
                    'max:500',
                ],
            ]);
        }

        /*
         * El Engine se encarga de evaluar la respuesta
         * y guardar el resultado dentro de la sesión.
         *
         * Importante:
         * para reorder puede recibir un array.
         */
        $this->engine->answer(
            $session,
            $data['answer']
        );

        return redirect()->route(
            'grammar-exercises.practice'
        );
    }

    /**
     * Avanza a la siguiente pregunta.
     */
    public function next()
    {
        $session = session(
            ExerciseEngine::SESSION_KEY
        );

        abort_unless(
            is_array($session),
            404
        );

        $current = (int) (
            $session['current'] ?? 0
        );

        /*
         * No permitimos avanzar si la pregunta actual
         * no existe.
         */
        abort_unless(
            isset($session['questions'][$current]),
            404
        );

        /*
         * ExerciseEngine comprueba que la pregunta actual
         * haya sido respondida antes de avanzar.
         */
        $session = $this->engine->next(
            $session
        );

        /*
         * Si ya no quedan preguntas, mostramos resultados.
         */
        if (
            $session['current']
            >= count($session['questions'])
        ) {
            return redirect()->route(
                'grammar-exercises.result'
            );
        }

        return redirect()->route(
            'grammar-exercises.practice'
        );
    }

    /**
     * Muestra los resultados finales.
     */
    public function result()
    {
        $session = session(
            ExerciseEngine::SESSION_KEY
        );

        /*
         * La página de resultados únicamente debe estar
         * disponible cuando la sesión terminó realmente.
         */
        abort_unless(
            is_array($session),
            404
        );

        $questions = $session['questions'] ?? [];
        $answers = $session['answers'] ?? [];

        abort_unless(
            is_array($questions)
            && is_array($answers),
            404
        );

        /*
         * No mostramos resultados parciales.
         */
        abort_unless(
            count($answers) === count($questions),
            404
        );

        $summary = $this->engine->summary(
            $session
        );

        return view(
            'grammar-exercises.result',
            [
                'session' => $session,
                'summary' => $summary,
            ]
        );
    }
}