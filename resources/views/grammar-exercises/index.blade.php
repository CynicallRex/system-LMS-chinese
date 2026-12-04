<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Práctica de gramática HSK 1 | Mandarin HSK</title>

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
            --danger: #ff7777;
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
        input,
        select {
            font: inherit;
        }

        .page {
            width: min(1100px, calc(100% - 32px));
            margin: 0 auto;
            padding: 42px 0 65px;
        }

        .header {
            margin-bottom: 30px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 25px;
            padding: 10px 16px;
            border: 1px solid rgba(232,189,98,.28);
            border-radius: 9px;
            background: rgba(232,189,98,.06);
            color: var(--gold-light);
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: all .2s ease;
        }

        .back-link:hover {
            border-color: var(--gold);
            background: rgba(232,189,98,.13);
            color: #fff0c5;
            transform: translateX(-3px);
        }

        .eyebrow {
            color: var(--gold);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .18em;
            text-transform: uppercase;
        }

        .header h1 {
            margin: 12px 0;
            font-size: clamp(28px, 4vw, 38px);
            font-weight: 750;
            letter-spacing: -.04em;
        }

        .description {
            max-width: 650px;
            margin: 0;
            color: var(--muted);
            font-size: 15px;
            line-height: 1.7;
        }

        .available-count {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 12px;
            padding: 8px 13px;
            border: 1px solid rgba(232,189,98,.25);
            border-radius: 30px;
            background: rgba(232,189,98,.07);
            color: var(--gold-light);
            font-size: 13px;
        }

        .form-panel {
            padding: 30px;
            border: 1px solid var(--border);
            border-radius: 18px;
            background: rgba(25,30,43,.96);
            box-shadow: 0 18px 55px rgba(0,0,0,.2);
        }

        .section {
            margin-bottom: 32px;
        }

        .section:last-of-type {
            margin-bottom: 0;
        }

        .section-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 10px;
        }

        .section-number {
            display: grid;
            width: 32px;
            height: 32px;
            flex-shrink: 0;
            place-items: center;
            border-radius: 9px;
            background: rgba(232,189,98,.13);
            color: var(--gold);
            font-size: 14px;
            font-weight: 800;
        }

        .section-heading h2 {
            margin: 0;
            font-size: 18px;
            font-weight: 700;
        }

        .section-description {
            margin: 0 0 18px 44px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.6;
        }

        .lessons-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }

        .lesson-option {
            position: relative;
            display: flex;
            min-height: 82px;
            align-items: flex-start;
            gap: 12px;
            padding: 16px;
            border: 1px solid #343b4c;
            border-radius: 12px;
            background: #10131c;
            cursor: pointer;
            transition:
                border-color .2s,
                background .2s,
                transform .2s;
        }

        .lesson-option:hover {
            border-color: rgba(232,189,98,.55);
            transform: translateY(-2px);
        }

        .lesson-option:has(input:checked) {
            border-color: var(--gold);
            background: rgba(232,189,98,.07);
        }

        .lesson-option input,
        .type-option input {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
            margin: 2px 0 0;
            accent-color: var(--gold);
            cursor: pointer;
        }

        .lesson-info {
            min-width: 0;
        }

        .lesson-title {
            display: block;
            margin-bottom: 5px;
            color: var(--text);
            font-size: 14px;
            font-weight: 700;
        }

        .lesson-name {
            display: block;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.5;
        }

        .types-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
        }

        .type-option {
            display: flex;
            align-items: center;
            gap: 10px;
            min-height: 48px;
            padding: 12px 14px;
            border: 1px solid #343b4c;
            border-radius: 10px;
            background: #10131c;
            color: var(--text);
            font-size: 13px;
            cursor: pointer;
            transition:
                border-color .2s,
                background .2s;
        }

        .type-option:hover {
            border-color: rgba(232,189,98,.55);
        }

        .type-option:has(input:checked) {
            border-color: var(--gold);
            background: rgba(232,189,98,.07);
        }

        .type-option.all-option {
            border-color: rgba(232,189,98,.35);
            background: rgba(232,189,98,.04);
        }

        .type-option.all-option:has(input:checked) {
            border-color: var(--gold);
            background: rgba(232,189,98,.10);
        }

        .type-label {
            flex: 1;
            min-width: 0;
        }

        .type-label strong {
            display: block;
            margin-bottom: 2px;
            color: var(--text);
            font-size: 13px;
        }

        .type-label small {
            display: block;
            color: var(--muted);
            font-size: 11px;
        }

        .selection-tools {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 14px;
        }

        .text-action {
            padding: 0;
            border: 0;
            background: transparent;
            color: var(--gold);
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .text-action:hover {
            color: var(--gold-light);
            text-decoration: underline;
        }

        .settings-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            align-items: end;
        }

        .field label {
            display: block;
            margin-bottom: 9px;
            color: var(--text);
            font-size: 13px;
            font-weight: 650;
        }

        .field select,
        .field input {
            width: 100%;
            height: 46px;
            padding: 0 13px;
            border: 1px solid #343b4c;
            border-radius: 9px;
            outline: none;
            background: #10131c;
            color: var(--text);
        }

        .field select:focus,
        .field input:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(232,189,98,.1);
        }

        .field select option {
            background: #191e2b;
            color: var(--text);
        }

        .submit-button {
            width: 100%;
            height: 46px;
            border: 0;
            border-radius: 9px;
            background: var(--gold);
            color: #171717;
            font-size: 14px;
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

        .validation-error {
            margin-top: 24px;
            padding: 14px 17px;
            border: 1px solid rgba(255,119,119,.3);
            border-radius: 10px;
            background: rgba(255,119,119,.08);
            color: var(--danger);
            font-size: 13px;
        }

        .footer {
            margin-top: 22px;
            color: var(--muted);
            font-size: 11px;
            text-align: center;
        }

        @media (max-width: 800px) {
            .lessons-grid,
            .types-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .settings-grid {
                grid-template-columns: 1fr 1fr;
            }

            .settings-grid .submit-field {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 520px) {
            .page {
                width: min(100% - 22px, 1100px);
                padding-top: 28px;
            }

            .form-panel {
                padding: 19px;
            }

            .lessons-grid,
            .types-grid,
            .settings-grid {
                grid-template-columns: 1fr;
            }

            .settings-grid .submit-field {
                grid-column: auto;
            }

            .section-description {
                margin-left: 0;
            }

            .header h1 {
                font-size: 27px;
            }
        }
    </style>
</head>

<body>

<div class="page">

    <header class="header">

        <a href="{{ route('dashboard') }}" class="back-link">
            <span>←</span>
            Volver al inicio
        </a>

        <div class="eyebrow">
            HSK 3.0 · HSK 1
        </div>

        <h1>Práctica de gramática</h1>

        <p class="description">
            Practica las reglas gramaticales mediante ejercicios variados
            y recibe explicaciones después de cada respuesta.
        </p>

        <div class="available-count">
            <span>◆</span>
            {{ $totalQuestions }} ejercicios disponibles
        </div>

    </header>


    <form method="POST"
          action="{{ route('grammar-exercises.start') }}"
          class="form-panel">

        @csrf


        {{-- SELECCIÓN DE LECCIONES --}}

        <section class="section">

            <div class="section-heading">
                <span class="section-number">1</span>

                <h2>Selecciona las lecciones</h2>
            </div>

            <p class="section-description">
                Elige las lecciones gramaticales que quieres practicar.
                Puedes seleccionar una o varias.
            </p>

            <div class="lessons-grid">

                @foreach($lessons as $number => $lesson)

                    <label class="lesson-option">

                        <input type="checkbox"
                               name="lessons[]"
                               value="{{ $number }}"
                               checked>

                        <span class="lesson-info">

                            <span class="lesson-title">
                                Lección {{ $number }}
                            </span>

                            <span class="lesson-name">
                                {{ $lesson['title'] }}
                            </span>

                        </span>

                    </label>

                @endforeach

            </div>

            <div class="selection-tools">

                <button type="button"
                        class="text-action"
                        id="select-all-lessons">
                    Seleccionar todas
                </button>

                <button type="button"
                        class="text-action"
                        id="clear-lessons">
                    Deseleccionar todas
                </button>

            </div>

        </section>


        {{-- MODALIDADES DE EJERCICIOS --}}

        <section class="section">

            <div class="section-heading">
                <span class="section-number">2</span>

                <h2>Modalidades de ejercicios</h2>
            </div>

            <p class="section-description">
                Selecciona una o varias modalidades. También puedes elegir
                "Todas" para incluir todos los tipos disponibles.
            </p>

            <div class="types-grid">

                {{-- TODAS --}}

                <label class="type-option all-option">

                    <input type="checkbox"
                           name="types[]"
                           value="all"
                           id="type-all"
                           checked>

                    <span class="type-label">

                        <strong>Todas</strong>

                        <small>
                            Todas las modalidades
                        </small>

                    </span>

                </label>


                {{-- MODALIDADES REALES --}}

                @foreach($types as $key => $label)

                    <label class="type-option">

                        <input type="checkbox"
                               name="types[]"
                               value="{{ $key }}">

                        <span class="type-label">

                            <strong>
                                {{ $label }}
                            </strong>

                        </span>

                    </label>

                @endforeach

            </div>

            <div class="selection-tools">

                <button type="button"
                        class="text-action"
                        id="select-all-types">
                    Seleccionar todas
                </button>

                <button type="button"
                        class="text-action"
                        id="clear-types">
                    Deseleccionar todas
                </button>

            </div>

        </section>


        {{-- CONFIGURACIÓN --}}

        <section class="section">

            <div class="section-heading">

                <span class="section-number">3</span>

                <h2>Configuración de la práctica</h2>

            </div>

            <p class="section-description">
                Ajusta la dificultad y la cantidad de preguntas de tu sesión.
            </p>

            <div class="settings-grid">

                <div class="field">

                    <label for="difficulty">
                        Dificultad
                    </label>

                    <select name="difficulty"
                            id="difficulty"
                            required>

                        <option value="mixed">
                            Mixta
                        </option>

                        <option value="basic">
                            Básica
                        </option>

                        <option value="intermediate">
                            Intermedia
                        </option>

                        <option value="hard">
                            Difícil
                        </option>

                    </select>

                </div>


                <div class="field">

                    <label for="count">
                        Cantidad de preguntas
                    </label>

                    <input type="number"
                           name="count"
                           id="count"
                           min="1"
                           max="100"
                           value="20"
                           required>

                </div>


                <div class="submit-field">

                    <button type="submit"
                            class="submit-button">
                        Comenzar práctica →
                    </button>

                </div>

            </div>

        </section>


        @if($errors->any())

            <div class="validation-error">
                {{ $errors->first() }}
            </div>

        @endif

    </form>


    <div class="footer">
        Mandarin HSK · Sistema de práctica de gramática HSK 3.0
    </div>

</div>


<script>
    document.addEventListener('DOMContentLoaded', function () {

        const lessonCheckboxes =
            document.querySelectorAll(
                'input[name="lessons[]"]'
            );

        const typeAll =
            document.getElementById('type-all');

        const realTypeCheckboxes =
            document.querySelectorAll(
                'input[name="types[]"]:not(#type-all)'
            );


        function setCheckboxes(checkboxes, checked) {

            checkboxes.forEach(function (checkbox) {
                checkbox.checked = checked;
            });

        }


        /*
         * LECCIONES
         */

        const selectAllLessons =
            document.getElementById(
                'select-all-lessons'
            );

        const clearLessons =
            document.getElementById(
                'clear-lessons'
            );


        if (selectAllLessons) {

            selectAllLessons.addEventListener(
                'click',
                function () {

                    setCheckboxes(
                        lessonCheckboxes,
                        true
                    );

                }
            );

        }


        if (clearLessons) {

            clearLessons.addEventListener(
                'click',
                function () {

                    setCheckboxes(
                        lessonCheckboxes,
                        false
                    );

                }
            );

        }


        /*
         * MODALIDADES
         *
         * "Todas" es una opción especial.
         * No es una modalidad real enviada al banco.
         */

        if (typeAll) {

            typeAll.addEventListener(
                'change',
                function () {

                    if (this.checked) {

                        setCheckboxes(
                            realTypeCheckboxes,
                            false
                        );

                    }

                }
            );

        }


        realTypeCheckboxes.forEach(
            function (checkbox) {

                checkbox.addEventListener(
                    'change',
                    function () {

                        if (this.checked && typeAll) {

                            typeAll.checked = false;

                        }


                        const anyRealTypeSelected =
                            Array.from(
                                realTypeCheckboxes
                            ).some(function (item) {

                                return item.checked;

                            });


                        if (
                            !anyRealTypeSelected
                            && typeAll
                        ) {

                            typeAll.checked = true;

                        }

                    }
                );

            }
        );


        const selectAllTypes =
            document.getElementById(
                'select-all-types'
            );

        const clearTypes =
            document.getElementById(
                'clear-types'
            );


        if (selectAllTypes) {

            selectAllTypes.addEventListener(
                'click',
                function () {

                    if (typeAll) {
                        typeAll.checked = true;
                    }

                    setCheckboxes(
                        realTypeCheckboxes,
                        false
                    );

                }
            );

        }


        if (clearTypes) {

            clearTypes.addEventListener(
                'click',
                function () {

                    if (typeAll) {
                        typeAll.checked = false;
                    }

                    setCheckboxes(
                        realTypeCheckboxes,
                        false
                    );

                }
            );

        }

    });
</script>

</body>
</html>