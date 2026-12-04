<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Práctica HSK | Mandarin HSK</title>

    <style>
        :root {
            --bg: #10131c;
            --panel: #191e2b;
            --gold: #e8bd62;
            --text: #f4f5f8;
            --muted: #aab2c3;
            --green: #53d69b;
            --red: #ff7777;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            padding: 24px 16px;
            background: #10131c;
            color: var(--text);
            font-family: "Segoe UI", Arial, sans-serif;
        }

        .container {
            width: min(760px, 100%);
            margin: 0 auto;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 26px;
        }

        .brand {
            color: var(--gold);
            font-weight: 800;
        }

        a {
            color: var(--muted);
            text-decoration: none;
        }

        a:hover { color: var(--gold); }

        .panel {
            padding: clamp(20px, 5vw, 34px);
            background: var(--panel);
            border: 1px solid #ffffff12;
            border-radius: 20px;
        }

        .progress-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            color: var(--muted);
            font-size: 13px;
        }

        .progress {
            height: 7px;
            margin: 14px 0 30px;
            overflow: hidden;
            background: #303748;
            border-radius: 10px;
        }

        .progress-fill {
            height: 100%;
            background: var(--gold);
            border-radius: inherit;
        }

        .eyebrow {
            color: var(--gold);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        h1 {
            margin: 14px 0;
            font-size: clamp(24px, 5vw, 34px);
        }

        .prompt {
            margin: 28px 0;
            padding: 28px 14px;
            background: #111622;
            border: 1px solid #ffffff0d;
            border-radius: 16px;
            text-align: center;
            font-size: clamp(27px, 6vw, 43px);
            font-weight: 750;
            overflow-wrap: anywhere;
        }

        .options {
            display: grid;
            gap: 12px;
        }

        .option {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 16px;
            background: #222a3a;
            border: 1px solid #ffffff12;
            border-radius: 12px;
            cursor: pointer;
            transition: .2s;
        }

        .option:hover {
            border-color: var(--gold);
        }

        .option input {
            accent-color: var(--gold);
            width: 17px;
            height: 17px;
            flex-shrink: 0;
        }

        .option:has(input:checked) {
            border-color: var(--gold);
            background: #e8bd6215;
        }

        .submit, .next, .secondary {
            display: block;
            width: 100%;
            margin-top: 22px;
            padding: 15px;
            border: 0;
            border-radius: 11px;
            font: inherit;
            font-weight: 800;
            text-align: center;
            cursor: pointer;
        }

        .submit, .next {
            background: var(--gold);
            color: #17140d;
        }

        .secondary {
            background: #303748;
            color: var(--text);
        }

        .submit:hover, .next:hover { filter: brightness(1.08); }

        .feedback {
            margin-top: 24px;
            padding: 20px;
            border: 1px solid;
            border-radius: 14px;
        }

        .feedback.correct {
            background: #53d69b12;
            border-color: #53d69b60;
        }

        .feedback.incorrect {
            background: #ff777712;
            border-color: #ff777760;
        }

        .feedback h2 {
            margin: 0 0 10px;
            font-size: 20px;
        }

        .correct-text { color: var(--green); }
        .incorrect-text { color: var(--red); }

        .explanation {
            margin-top: 14px;
            padding-top: 14px;
            border-top: 1px solid #ffffff18;
            line-height: 1.7;
        }

        .error {
            color: var(--red);
            margin-top: 12px;
            font-size: 13px;
        }

        @media (max-width: 480px) {
            .top { align-items: flex-start; }
            .panel { padding: 18px; }
            .option { padding: 14px; }
        }
    </style>
</head>
<body>
    <main class="container">
        <header class="top">
            <div class="brand">文 Mandarin HSK</div>
            <a href="{{ route('exercises.index') }}">Salir de la práctica</a>
        </header>

        <section class="panel">
            <div class="progress-row">
                <span>HSK {{ $practice['level'] }}</span>
                <span>Pregunta {{ $questionNumber }} de {{ $practice['total'] }}</span>
            </div>

            <div class="progress">
                <div
                    class="progress-fill"
                    style="width: {{ ($questionNumber / $practice['total']) * 100 }}%"
                ></div>
            </div>

            <p class="eyebrow">{{ $question['instruction'] }}</p>
            <h1>¿Cuál es tu respuesta?</h1>

            <div class="prompt">{{ $question['prompt'] }}</div>

            @if ($feedback === null)
                <form method="POST" action="{{ route('exercises.answer') }}">
                    @csrf

                    <div class="options">
                        @foreach ($question['options'] as $index => $option)
                            <label class="option">
                                <input
                                    type="radio"
                                    name="option"
                                    value="{{ $index }}"
                                    required
                                >
                                <span>{{ $option }}</span>
                            </label>
                        @endforeach
                    </div>

                    @error('option')
                        <p class="error">{{ $message }}</p>
                    @enderror

                    <button class="submit" type="submit">
                        Comprobar respuesta
                    </button>
                </form>
            @else
                <div class="feedback {{ $feedback['is_correct'] ? 'correct' : 'incorrect' }}">
                    @if ($feedback['is_correct'])
                        <h2 class="correct-text">¡Correcto!</h2>
                        <p>Has elegido la respuesta adecuada.</p>
                    @else
                        <h2 class="incorrect-text">Respuesta incorrecta</h2>
                        <p>
                            Tu respuesta:
                            {{ $question['options'][$feedback['selected_index']] }}
                        </p>
                        <p>
                            Respuesta correcta:
                            <strong>{{ $feedback['correct_answer'] }}</strong>
                        </p>
                    @endif

                    <div class="explanation">
                        <strong>Repaso de vocabulario</strong>
                        <p>{{ $feedback['explanation'] }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('exercises.next') }}">
                    @csrf

                    <button class="next" type="submit">
                        {{ $questionNumber >= $practice['total']
                            ? 'Ver resultados finales →'
                            : 'Siguiente pregunta →' }}
                    </button>
                </form>
            @endif
        </section>
    </main>
</body>
</html>