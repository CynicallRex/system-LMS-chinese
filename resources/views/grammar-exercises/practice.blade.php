<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Práctica de gramática · HSK 1</title>

    <style>
        :root {
            --bg: #10131c;
            --panel: #191e2b;
            --panel-light: #222a3a;
            --gold: #e8bd62;
            --gold-light: #ffe5a1;
            --text: #f4f5f8;
            --muted: #aab2c3;
            --border: rgba(255,255,255,.09);
            --success: #7ed6a8;
            --danger: #ff9292;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background:
                radial-gradient(
                    ellipse at top left,
                    #28283b 0%,
                    transparent 45%
                ),
                var(--bg);
            color: var(--text);
            font-family: "Segoe UI", Arial, sans-serif;
        }

        button,
        input {
            font: inherit;
        }

        button {
            -webkit-tap-highlight-color: transparent;
        }

        .page {
            width: min(900px, calc(100% - 32px));
            margin: 0 auto;
            padding: 38px 0 65px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .exit-link {
            color: var(--gold);
            font-size: 13px;
            font-weight: 650;
            text-decoration: none;
        }

        .exit-link:hover {
            color: var(--gold-light);
        }

        .question-counter {
            color: var(--muted);
            font-size: 13px;
            font-weight: 650;
            white-space: nowrap;
        }

        .progress-section {
            margin-bottom: 25px;
        }

        .progress-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 9px;
            color: var(--muted);
            font-size: 11px;
        }

        .progress-track {
            height: 7px;
            overflow: hidden;
            border-radius: 20px;
            background: #343b4c;
        }

        .progress-fill {
            height: 100%;
            border-radius: inherit;
            background: linear-gradient(
                90deg,
                #c99a43,
                var(--gold-light)
            );
            transition: width .3s ease;
        }

        .exercise-card {
            padding: 34px;
            border: 1px solid var(--border);
            border-radius: 18px;
            background: rgba(25,30,43,.97);
            box-shadow: 0 20px 60px rgba(0,0,0,.22);
        }

        .metadata {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
            margin-bottom: 22px;
        }

        .meta-badge {
            display: inline-flex;
            align-items: center;
            min-height: 29px;
            padding: 5px 11px;
            border: 1px solid #343b4c;
            border-radius: 7px;
            background: #222a3a;
            color: #d8deea;
            font-size: 11px;
            font-weight: 650;
        }

        .meta-badge.lesson {
            border-color: rgba(232,189,98,.3);
            background: rgba(232,189,98,.08);
            color: var(--gold-light);
        }

        .lesson-name {
            margin-bottom: 10px;
            color: var(--muted);
            font-size: 12px;
            letter-spacing: .02em;
        }

        .question-title {
            margin: 0 0 28px;
            color: var(--text);
            font-size: clamp(21px, 3vw, 27px);
            font-weight: 750;
            line-height: 1.5;
            letter-spacing: -.025em;
        }

        /*
         * INFORMACIÓN DE VOCABULARIO
         */

        .vocabulary-panel {
            display: grid;
            gap: 12px;
            margin-bottom: 26px;
        }

        .vocabulary-card {
            padding: 17px 19px;
            border: 1px solid #343b4c;
            border-radius: 12px;
            background: #10131c;
        }

        .vocabulary-hanzi {
            color: var(--gold-light);
            font-size: 25px;
            font-weight: 750;
            line-height: 1.35;
        }

        .vocabulary-pinyin {
            margin-top: 5px;
            color: #d7ddeb;
            font-size: 15px;
            line-height: 1.5;
        }

        .vocabulary-meaning {
            margin-top: 5px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.5;
        }

        .vocabulary-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            margin-top: 9px;
        }

        .vocabulary-tag {
            display: inline-flex;
            align-items: center;
            padding: 4px 8px;
            border: 1px solid #343b4c;
            border-radius: 6px;
            color: var(--muted);
            font-size: 10px;
        }

        /*
         * ORDENAR PALABRAS
         */

        .reorder-panel {
            margin-bottom: 26px;
        }

        .reorder-section {
            margin-bottom: 17px;
        }

        .reorder-heading {
            margin-bottom: 10px;
            color: var(--muted);
            font-size: 11px;
            font-weight: 750;
            letter-spacing: .09em;
            text-transform: uppercase;
        }

        .reorder-area {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
            min-height: 64px;
            padding: 14px;
            border: 1px dashed #454e62;
            border-radius: 11px;
            background: #10131c;
        }

        .reorder-area.answer-area-box {
            border-color: rgba(232,189,98,.35);
            background: rgba(232,189,98,.035);
        }

        .reorder-empty {
            display: flex;
            align-items: center;
            min-height: 34px;
            color: #737d90;
            font-size: 13px;
            user-select: none;
        }

        .reorder-token {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 7px 14px;
            border: 1px solid #454e62;
            border-radius: 9px;
            background: #222a3a;
            color: var(--gold-light);
            font-size: 17px;
            font-weight: 650;
            cursor: pointer;
            user-select: none;
            touch-action: manipulation;
            transition:
                border-color .18s,
                background .18s,
                transform .18s,
                box-shadow .18s;
        }

        .reorder-token:hover,
        .reorder-token:focus-visible {
            border-color: var(--gold);
            background: rgba(232,189,98,.09);
            outline: none;
            transform: translateY(-1px);
            box-shadow: 0 5px 16px rgba(0,0,0,.18);
        }

        .reorder-token.selected {
            border-color: rgba(232,189,98,.65);
            background: rgba(232,189,98,.11);
        }

        /*
         * ELEMENTOS DISPONIBLES
         */

        .tokens-panel {
            margin-bottom: 26px;
            padding: 19px;
            border: 1px solid #343b4c;
            border-radius: 12px;
            background: #10131c;
        }

        .tokens-heading {
            margin-bottom: 13px;
            color: var(--muted);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
        }

        .tokens-list {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
        }

        .token {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 43px;
            min-height: 40px;
            padding: 7px 13px;
            border: 1px solid #454e62;
            border-radius: 8px;
            background: #222a3a;
            color: var(--gold-light);
            font-size: 17px;
            font-weight: 650;
        }

        /*
         * RESPUESTA
         */

        .answer-area {
            margin-top: 25px;
        }

        .answer-heading {
            margin-bottom: 13px;
            color: var(--text);
            font-size: 13px;
            font-weight: 700;
        }

        .options-list {
            display: grid;
            gap: 11px;
            margin-bottom: 25px;
        }

        .option-label {
            display: flex;
            align-items: center;
            gap: 13px;
            min-height: 59px;
            padding: 15px 17px;
            border: 1px solid #343b4c;
            border-radius: 11px;
            background: #10131c;
            color: var(--text);
            font-size: 15px;
            cursor: pointer;
            transition:
                border-color .2s,
                background .2s,
                transform .2s;
        }

        .option-label:hover {
            border-color: rgba(232,189,98,.65);
            transform: translateX(2px);
        }

        .option-label:has(input:checked) {
            border-color: var(--gold);
            background: rgba(232,189,98,.08);
        }

        .option-label input {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            accent-color: var(--gold);
        }

        .answer-input {
            width: 100%;
            min-height: 55px;
            padding: 14px 17px;
            border: 1px solid #454e62;
            border-radius: 10px;
            outline: none;
            background: #10131c;
            color: var(--text);
            font-size: 16px;
            transition:
                border-color .2s,
                box-shadow .2s;
        }

        .answer-input:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(232,189,98,.1);
        }

        .answer-input::placeholder {
            color: #737d90;
        }

        .submit-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            min-height: 48px;
            padding: 0 24px;
            border: 0;
            border-radius: 9px;
            background: var(--gold);
            color: #171717;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
            transition:
                background .2s,
                transform .2s;
        }

        .submit-button:hover {
            background: var(--gold-light);
            transform: translateY(-2px);
        }

        /*
         * RETROALIMENTACIÓN
         */

        .feedback {
            margin-top: 27px;
            padding: 23px;
            border: 1px solid;
            border-radius: 12px;
            background: #10131c;
        }

        .feedback.correct {
            border-color: rgba(77,174,126,.55);
        }

        .feedback.incorrect {
            border-color: rgba(210,91,91,.55);
        }

        .feedback-heading {
            display: flex;
            align-items: center;
            gap: 11px;
            margin: 0 0 19px;
            font-size: 19px;
            font-weight: 750;
        }

        .feedback.correct .feedback-heading {
            color: var(--success);
        }

        .feedback.incorrect .feedback-heading {
            color: var(--danger);
        }

        .feedback-icon {
            display: grid;
            width: 32px;
            height: 32px;
            place-items: center;
            border-radius: 50%;
            background: rgba(255,255,255,.07);
            font-size: 17px;
        }

        .answer-detail {
            display: grid;
            gap: 12px;
        }

        .detail-label {
            display: block;
            margin-bottom: 5px;
            color: var(--muted);
            font-size: 11px;
            font-weight: 750;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .detail-value {
            color: var(--text);
            font-size: 14px;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .expected-answer {
            padding: 12px 14px;
            border: 1px solid rgba(232,189,98,.22);
            border-radius: 9px;
            background: rgba(232,189,98,.06);
        }

        /*
         * INFORMACIÓN POST-RESPUESTA
         */

        .post-answer-vocabulary {
            margin-top: 22px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
        }

        .post-answer-title {
            margin-bottom: 12px;
            color: var(--gold);
            font-size: 13px;
            font-weight: 750;
        }

        .post-answer-card {
            margin-bottom: 10px;
            padding: 15px;
            border: 1px solid #343b4c;
            border-radius: 10px;
            background: rgba(34,42,58,.55);
        }

        .post-answer-card:last-child {
            margin-bottom: 0;
        }

        .post-answer-hanzi {
            color: var(--gold-light);
            font-size: 21px;
            font-weight: 750;
        }

        .post-answer-pinyin {
            margin-top: 4px;
            color: #d7ddeb;
            font-size: 14px;
        }

        .post-answer-meaning {
            margin-top: 4px;
            color: var(--muted);
            font-size: 13px;
        }

        /*
         * EXPLICACIÓN Y REGLA
         */

        .explanation-panel {
            margin-top: 20px;
            padding-top: 18px;
            border-top: 1px solid var(--border);
        }

        .explanation-title,
        .rule-title {
            margin-bottom: 9px;
            color: var(--gold);
            font-size: 13px;
            font-weight: 750;
        }

        .explanation-text,
        .rule-text {
            margin: 0;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.8;
            white-space: pre-line;
        }

        .rule-panel {
            margin-top: 18px;
            padding: 17px;
            border-left: 3px solid var(--gold);
            border-radius: 0 9px 9px 0;
            background: rgba(232,189,98,.06);
        }

        .error-message {
            margin-top: 17px;
            color: var(--danger);
            font-size: 13px;
        }

        .navigation {
            display: flex;
            justify-content: flex-end;
            margin-top: 25px;
        }

        @media (max-width: 600px) {
            .page {
                width: calc(100% - 22px);
                padding-top: 25px;
            }

            .exercise-card {
                padding: 21px;
            }

            .topbar {
                align-items: flex-start;
            }

            .question-title {
                font-size: 21px;
            }

            .submit-button {
                width: 100%;
            }

            .navigation {
                display: block;
            }

            .feedback {
                padding: 17px;
            }

            .reorder-token {
                min-height: 44px;
                padding: 7px 12px;
                font-size: 16px;
            }
        }
    </style>
</head>

<body>

@php
    $index = $session['current'];
    $total = count($session['questions']);

    $percentage = $total > 0
        ? (($index + 1) / $total) * 100
        : 0;

    $typeLabels = app(
        \App\Services\HSK\ExerciseBank::class
    )->availableTypes();

    $presentation = $question['presentation'] ?? [];

    $showPinyinBefore = (bool) (
        $presentation['show_pinyin_before_answer'] ?? false
    );

    $showMeaningBefore = (bool) (
        $presentation['show_meaning_before_answer'] ?? false
    );

    $showPinyinAfter = (bool) (
        $presentation['show_pinyin_after_answer'] ?? false
    );

    $showMeaningAfter = (bool) (
        $presentation['show_meaning_after_answer'] ?? false
    );

    $vocabularyData = $question['vocabulary_data'] ?? [];

    if (!is_array($vocabularyData)) {
        $vocabularyData = [];
    }

    $interaction = $question['interaction'] ?? 'short_answer';

    $isReorder = $interaction === 'reorder';

    $submittedDisplay = $answer['submitted'] ?? '';

    if (is_array($submittedDisplay)) {
        $submittedDisplay = implode(' ', $submittedDisplay);
    }

    $correctDisplay = $answer['correct_answer'] ?? '';

    if (is_array($correctDisplay)) {
        $correctDisplay = implode(' ', $correctDisplay);
    }
@endphp

<div class="page">

    {{-- BARRA SUPERIOR --}}

    <div class="topbar">

        <a href="{{ route('grammar-exercises.index') }}"
           class="exit-link">
            ← Salir de la práctica
        </a>

        <span class="question-counter">
            Pregunta {{ $index + 1 }} de {{ $total }}
        </span>

    </div>

    {{-- PROGRESO --}}

    <div class="progress-section">

        <div class="progress-info">
            <span>PROGRESO DE LA SESIÓN</span>
            <span>{{ round($percentage) }}%</span>
        </div>

        <div class="progress-track">
            <div class="progress-fill"
                 style="width: {{ $percentage }}%">
            </div>
        </div>

    </div>

    {{-- TARJETA DEL EJERCICIO --}}

    <main class="exercise-card">

        {{-- INFORMACIÓN DEL EJERCICIO --}}

        <div class="metadata">

            <span class="meta-badge lesson">
                Lección {{ $question['lesson_number'] }}
            </span>

            <span class="meta-badge">
                {{ $typeLabels[$question['type']] ?? $question['type'] }}
            </span>

            <span class="meta-badge">
                {{ \App\Services\HSK\ExerciseEngine::DIFFICULTIES[$question['difficulty'] ?? 'basic']
                    ?? ucfirst($question['difficulty'] ?? 'basic') }}
            </span>

        </div>

        <div class="lesson-name">
            {{ $question['lesson_title'] }}
        </div>

        {{-- ENUNCIADO --}}

        <h1 class="question-title">
            {{ $question['prompt'] }}
        </h1>

        {{-- VOCABULARIO DE APOYO --}}

        @if(!$answer && !empty($vocabularyData))

            <section class="vocabulary-panel">

                @foreach($vocabularyData as $word)

                    <article class="vocabulary-card">

                        @if(!empty($word['hanzi']))
                            <div class="vocabulary-hanzi">
                                {{ $word['hanzi'] }}
                            </div>
                        @endif

                        @if($showPinyinBefore && !empty($word['pinyin']))
                            <div class="vocabulary-pinyin">
                                {{ $word['pinyin'] }}
                            </div>
                        @endif

                        @if($showMeaningBefore && !empty($word['meaning_es']))
                            <div class="vocabulary-meaning">
                                {{ $word['meaning_es'] }}
                            </div>
                        @endif

                        @if(
                            !empty($word['part_of_speech'])
                            || !empty($word['syllabus_number'])
                        )

                            <div class="vocabulary-meta">

                                @if(!empty($word['part_of_speech']))
                                    <span class="vocabulary-tag">
                                        {{ $word['part_of_speech'] }}
                                    </span>
                                @endif

                                @if(!empty($word['syllabus_number']))
                                    <span class="vocabulary-tag">
                                        HSK1 #{{ $word['syllabus_number'] }}
                                    </span>
                                @endif

                            </div>

                        @endif

                    </article>

                @endforeach

            </section>

        @endif

        {{-- ELEMENTOS DISPONIBLES / ORDENAR --}}

        @if(!$answer && $isReorder)

            <section class="reorder-panel">

                <div class="reorder-section">

                    <div class="reorder-heading">
                        Tu respuesta
                    </div>

                    <div class="reorder-area answer-area-box"
                         id="selectedTokens">

                        <span class="reorder-empty"
                              id="selectedEmpty">
                            Pulsa las palabras en el orden correcto.
                        </span>

                    </div>

                </div>

                <div class="reorder-section">

                    <div class="reorder-heading">
                        Elementos disponibles
                    </div>

                    <div class="reorder-area"
                         id="availableTokens">

                        @foreach($question['tokens'] ?? [] as $tokenIndex => $token)

                            <button type="button"
                                    class="reorder-token"
                                    data-token="{{ $token }}"
                                    data-index="{{ $tokenIndex }}">
                                {{ $token }}
                            </button>

                        @endforeach

                    </div>

                </div>

            </section>

        @elseif(!$answer && !empty($question['tokens']))

            {{-- ELEMENTOS DISPONIBLES INFORMATIVOS --}}

            <section class="tokens-panel">

                <div class="tokens-heading">
                    Elementos disponibles
                </div>

                <div class="tokens-list">

                    @foreach($question['tokens'] as $token)

                        <span class="token">
                            {{ $token }}
                        </span>

                    @endforeach

                </div>

            </section>

        @endif

        {{-- FORMULARIO DE RESPUESTA --}}

        @if(!$answer)

            <form method="POST"
                  action="{{ route('grammar-exercises.answer') }}"
                  id="answerForm">

                @csrf

                <section class="answer-area">

                    @if($isReorder)

                        <div class="answer-heading">
                            Ordena los elementos para formar la oración correcta
                        </div>

                        <div id="hiddenAnswers"></div>

                    @elseif(!empty($question['options']))

                        <div class="answer-heading">
                            Selecciona la respuesta correcta
                        </div>

                        <div class="options-list">

                            @foreach($question['options'] as $option)

                                <label class="option-label">

                                    <input type="radio"
                                           name="answer"
                                           value="{{ $option }}"
                                           required>

                                    <span>{{ $option }}</span>

                                </label>

                            @endforeach

                        </div>

                    @else

                        <div class="answer-heading">
                            Escribe tu respuesta
                        </div>

                        <input type="text"
                               name="answer"
                               class="answer-input"
                               required
                               maxlength="500"
                               autocomplete="off"
                               placeholder="Escribe tu respuesta...">

                    @endif

                </section>

                <button type="submit"
                        class="submit-button"
                        id="submitAnswer">

                    Comprobar respuesta →

                </button>

            </form>

        @else

            {{-- RETROALIMENTACIÓN --}}

            <section class="feedback {{ ($answer['correct'] ?? false)
                ? 'correct'
                : 'incorrect' }}">

                <h2 class="feedback-heading">

                    <span class="feedback-icon">
                        {{ ($answer['correct'] ?? false) ? '✓' : '✕' }}
                    </span>

                    {{ ($answer['correct'] ?? false)
                        ? '¡Respuesta correcta!'
                        : 'Respuesta incorrecta' }}

                </h2>

                <div class="answer-detail">

                    <div>

                        <span class="detail-label">
                            Tu respuesta
                        </span>

                        <div class="detail-value">
                            {{ $submittedDisplay }}
                        </div>

                    </div>

                    @if(!($answer['correct'] ?? false))

                        <div class="expected-answer">

                            <span class="detail-label">
                                Respuesta esperada
                            </span>

                            <div class="detail-value">
                                {{ $correctDisplay }}
                            </div>

                        </div>

                    @endif

                </div>

                {{-- INFORMACIÓN DE VOCABULARIO DESPUÉS DE RESPONDER --}}

                @if(
                    ($showPinyinAfter || $showMeaningAfter)
                    && !empty($vocabularyData)
                )

                    <div class="post-answer-vocabulary">

                        <div class="post-answer-title">
                            Información de vocabulario
                        </div>

                        @foreach($vocabularyData as $word)

                            <div class="post-answer-card">

                                @if(!empty($word['hanzi']))
                                    <div class="post-answer-hanzi">
                                        {{ $word['hanzi'] }}
                                    </div>
                                @endif

                                @if(
                                    $showPinyinAfter
                                    && !empty($word['pinyin'])
                                )
                                    <div class="post-answer-pinyin">
                                        {{ $word['pinyin'] }}
                                    </div>
                                @endif

                                @if(
                                    $showMeaningAfter
                                    && !empty($word['meaning_es'])
                                )
                                    <div class="post-answer-meaning">
                                        {{ $word['meaning_es'] }}
                                    </div>
                                @endif

                            </div>

                        @endforeach

                    </div>

                @endif

                {{-- EXPLICACIÓN --}}

                @if(!empty($answer['explanation']))

                    <div class="explanation-panel">

                        <div class="explanation-title">
                            Explicación
                        </div>

                        <p class="explanation-text">
                            {{ $answer['explanation'] }}
                        </p>

                    </div>

                @endif

            </section>

            {{-- REGLA GRAMATICAL --}}

            @if(!empty($answer['rule']))

                <section class="rule-panel">

                    <div class="rule-title">
                        Regla gramatical
                    </div>

                    <p class="rule-text">
                        {{ $answer['rule'] }}
                    </p>

                </section>

            @endif

            {{-- SIGUIENTE PREGUNTA --}}

            <div class="navigation">

                <form method="POST"
                      action="{{ route('grammar-exercises.next') }}">

                    @csrf

                    <button type="submit"
                            class="submit-button">

                        {{ $index + 1 === $total
                            ? 'Ver resultados →'
                            : 'Siguiente pregunta →' }}

                    </button>

                </form>

            </div>

        @endif

        @error('answer')

            <div class="error-message">
                {{ $message }}
            </div>

        @enderror

    </main>

</div>

@if(!$answer && $isReorder)

<script>
document.addEventListener('DOMContentLoaded', function () {

    const available = document.getElementById('availableTokens');
    const selected = document.getElementById('selectedTokens');
    const hiddenAnswers = document.getElementById('hiddenAnswers');
    const selectedEmpty = document.getElementById('selectedEmpty');
    const form = document.getElementById('answerForm');

    if (!available || !selected || !hiddenAnswers || !form) {
        return;
    }

    function updateEmptyState() {
        const tokens = selected.querySelectorAll('.reorder-token');

        if (selectedEmpty) {
            selectedEmpty.style.display =
                tokens.length === 0 ? 'flex' : 'none';
        }
    }

    function updateHiddenInputs() {
        hiddenAnswers.innerHTML = '';

        const selectedTokens =
            selected.querySelectorAll('.reorder-token');

        selectedTokens.forEach(function (token) {

            const input = document.createElement('input');

            input.type = 'hidden';
            input.name = 'answer[]';
            input.value = token.dataset.token;

            hiddenAnswers.appendChild(input);
        });

        updateEmptyState();
    }

    function moveToken(token, destination) {
        destination.appendChild(token);
        token.classList.toggle(
            'selected',
            destination === selected
        );

        updateHiddenInputs();
    }

    available.addEventListener('click', function (event) {

        const token = event.target.closest('.reorder-token');

        if (!token) {
            return;
        }

        moveToken(token, selected);
    });

    selected.addEventListener('click', function (event) {

        const token = event.target.closest('.reorder-token');

        if (!token) {
            return;
        }

        moveToken(token, available);
    });

    form.addEventListener('submit', function (event) {

        const selectedTokens =
            selected.querySelectorAll('.reorder-token');

        if (selectedTokens.length === 0) {
            event.preventDefault();

            alert(
                'Selecciona los elementos para formar la respuesta.'
            );

            return;
        }

        updateHiddenInputs();
    });

    updateHiddenInputs();
});
</script>

@endif

</body>
</html>