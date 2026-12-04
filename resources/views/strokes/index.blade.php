
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Práctica de trazos | Mandarin HSK Studio</title>

    <style>
        :root {
            --bg: #f4f6fa;
            --navy: #17243b;
            --primary: #3157a4;
            --accent: #c83d43;
            --gold: #d9ae55;
            --text: #202b3c;
            --muted: #6c7789;
            --border: #dce2ec;
            --white: #fff;
            --success: #18794e;
            --error: #b42318;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: "Segoe UI", Arial, sans-serif;
        }

        a { color: inherit; text-decoration: none; }

        .topbar {
            background: var(--navy);
            color: var(--white);
            padding: 20px 5%;
            border-bottom: 4px solid var(--gold);
        }

        .topbar-inner {
            max-width: 1150px;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .brand { font-size: 1.15rem; font-weight: 800; }
        .brand span { color: var(--gold); }

        .top-links { display: flex; gap: 10px; flex-wrap: wrap; }

        .top-links a {
            border: 1px solid #56647b;
            padding: 9px 13px;
            border-radius: 9px;
            font-size: .9rem;
        }

        .container {
            max-width: 1000px;
            margin: 32px auto;
            padding: 0 18px 40px;
        }

        .heading { margin-bottom: 22px; }
        .heading h1 { margin: 0 0 8px; color: var(--navy); }
        .heading p { margin: 0; color: var(--muted); line-height: 1.6; }

        .card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 24px;
            margin-bottom: 20px;
            box-shadow: 0 8px 25px rgba(23, 36, 59, .05);
        }

.filters {
    display: grid;
    grid-template-columns: 180px minmax(220px, 1fr) minmax(280px, 1.4fr);
    gap: 16px;
    align-items: end;
    width: 100%;
}

.filters > div {
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.filters label {
    display: block;
    margin: 0;
}

.filters input,
.filters select {
    width: 100%;
    min-width: 0;
    box-sizing: border-box;
}

.filters small {
    display: block;
    margin: 0;
}

@media (max-width: 760px) {
    .filters {
        grid-template-columns: 1fr;
    }
}

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: 700;
            font-size: .9rem;
        }

        select, button {
            width: 100%;
            min-height: 44px;
            border-radius: 10px;
            font: inherit;
        }

        select {
            padding: 10px;
            border: 1px solid var(--border);
            background: white;
            color: var(--text);
        }

        button {
            cursor: pointer;
            border: 0;
            padding: 11px 15px;
            font-weight: 700;
            transition: opacity .2s, transform .2s;
        }

        button:hover { opacity: .9; transform: translateY(-1px); }
        button:disabled { cursor: not-allowed; opacity: .55; transform: none; }

        .btn-primary { background: var(--primary); color: white; }
        .btn-dark { background: var(--navy); color: white; }
        .btn-gold { background: var(--gold); color: #242424; }
        .btn-light { background: #edf1f7; color: var(--navy); border: 1px solid var(--border); }

        .workspace {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            gap: 24px;
            align-items: start;
        }

        .character-info { text-align: center; }
        .level-tag {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 30px;
            background: #fff2d6;
            color: #805a12;
            font-size: .8rem;
            font-weight: 800;
        }

        .big-character {
            margin: 18px 0 8px;
            color: var(--navy);
            font-size: clamp(3rem, 8vw, 5rem);
            font-weight: 700;
        }

        .pinyin { color: var(--primary); font-size: 1.25rem; font-weight: 800; }
        .meaning { color: var(--muted); margin-top: 7px; }

        .writer-wrap {
            width: 100%;
            max-width: 340px;
            margin: 0 auto;
            padding: 12px;
            border-radius: 16px;
            background: #fff;
            border: 1px solid var(--border);
        }

        #hanzi-writer {
            width: 100%;
            aspect-ratio: 1 / 1;
            touch-action: none;
        }

        #hanzi-writer svg {
            width: 100%;
            height: 100%;
            display: block;
        }

        .canvas-caption {
            color: var(--muted);
            font-size: .84rem;
            text-align: center;
            line-height: 1.5;
            margin-top: 12px;
        }

        .button-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            margin-top: 16px;
        }

        .status {
            margin-top: 18px;
            padding: 13px 15px;
            border-radius: 10px;
            background: #edf1f7;
            color: var(--navy);
            line-height: 1.5;
            min-height: 48px;
        }

        .status.success { background: #e7f6ed; color: var(--success); }
        .status.error { background: #fcebea; color: var(--error); }

        .notice {
            color: var(--muted);
            font-size: .86rem;
            line-height: 1.6;
            margin-top: 15px;
        }

        .empty { text-align: center; padding: 35px 10px; }
        .empty h2 { color: var(--navy); }

        @media (max-width: 700px) {
            .workspace { grid-template-columns: 1fr; }
            .filters { grid-template-columns: 1fr; }
            .card { padding: 18px; }
            .container { margin-top: 22px; }
        }
    </style>
</head>
<body>
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="{{ route('dashboard') }}">
            Mandarin <span>HSK</span> Studio
        </a>

        <nav class="top-links">
            <a href="{{ route('exercises.index') }}">Ejercicios</a>
            <a href="{{ route('vocabulary.index') }}">Vocabulario</a>
            <a href="{{ route('dashboard') }}">Dashboard</a>
        </nav>
    </div>
</header>

<main class="container">
    <section class="heading">
        <h1>Práctica de escritura china</h1>
        <p>
            Aprende el orden de los trazos y practica cada carácter con
            retroalimentación inmediata.
        </p>
    </section>


<section class="card">
    <form method="GET"
          action="{{ route('strokes.index') }}"
          id="stroke-filters"
          class="filters">

        <div>
            <label for="level">Nivel HSK</label>
            <select id="level" name="level">
                @foreach ([1, 2, 3] as $optionLevel)
                    <option value="{{ $optionLevel }}"
                        @selected($level === $optionLevel)>
                        HSK {{ $optionLevel }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="pinyin-search">Buscar por pinyin</label>
            <input
                type="search"
                id="pinyin-search"
                placeholder="Ej.: ai, ni, xihuan"
                autocomplete="off"
            >
            <small>Busca por pinyin</small>
        </div>

        <div>
    <label for="character">Palabra o carácter</label>

    <select id="character"
            name="selection"
            @disabled($options->isEmpty())>

        @foreach ($options as $item)
            <option
                value="{{ $item->selection }}"
                data-pinyin="{{ $item->pinyin }}"
                @selected(
                    $selectedWord &&
                    $selectedWord->selection === $item->selection
                )>
                @if ($item->type === 'word')
                    Palabra:
                @else
                    Carácter:
                @endif

                {{ $item->hanzi }} — {{ $item->pinyin }}
                · {{ $item->meaning_es }}
            </option>
        @endforeach
    </select>
</div>
    </form>
</section>


<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('stroke-filters');
    const level = document.getElementById('level');
    const character = document.getElementById('character');
    const search = document.getElementById('pinyin-search');

    // Conserva las opciones originales, aunque el selector se filtre.
    const allOptions = Array.from(character.options)
        .filter(option => option.value !== '')
        .map(option => ({
            value: option.value,
            pinyin: option.dataset.pinyin || '',
            label: option.textContent.trim()
        }));

    function normalizePinyin(value) {
        return value
            .toLocaleLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/ü/g, 'v')
            .trim();
    }

    function filterByPinyin() {
    const query = normalizePinyin(search.value);

    const matches = allOptions.filter(option =>
        normalizePinyin(option.pinyin).includes(query)
    );

    character.replaceChildren();

    const placeholder = document.createElement('option');
    placeholder.value = '';
    placeholder.textContent = matches.length === 0
        ? 'No se encontraron coincidencias'
        : `Selecciona una opción (${matches.length})`;

    character.add(placeholder);

    matches.forEach(item => {
        const option = document.createElement('option');
        option.value = item.value;
        option.textContent = item.label;
        option.dataset.pinyin = item.pinyin;
        character.add(option);
    });

    character.selectedIndex = 0;
}

    level.addEventListener('change', function () {
        form.requestSubmit();
    });

    character.addEventListener('change', function () {
        if (character.value === '') {
            return;
        }

        form.requestSubmit();
    });

    search.addEventListener('input', filterByPinyin);

    // Muestra todas las opciones al abrir la página.
    filterByPinyin();
});
</script>


    @if (!$selectedWord)
        <section class="card empty">
            <h2>No hay caracteres disponibles</h2>
            <p>
                Este nivel no tiene vocabulario de un solo carácter con los
                datos necesarios para esta primera versión.
            </p>
        </section>
    @else
        <section class="workspace">
            <article class="card character-info">
                <span class="level-tag">HSK {{ $level }} · Escritura</span>

                <div class="big-character">
                    {{ $selectedWord->hanzi }}
                </div>

                <div class="pinyin">{{ $selectedWord->pinyin }}</div>
                <div class="meaning">{{ $selectedWord->meaning_es }}</div>
                <div class="notice">Palabra de referencia: {{ $selectedWord->source_word }}</div>

                <hr style="border:0;border-top:1px solid var(--border);margin:24px 0">

                <h3>Orden de los trazos</h3>
                <p class="notice">
                    Observa la animación antes de practicar. Sigue la dirección
                    indicada por el ejercicio y completa un trazo cada vez.
                </p>

                <button type="button" id="animate-button" class="btn-gold">
                    Ver animación
                </button>

                <div class="notice">
                    Los datos gráficos se cargan por carácter desde el servicio
                    CDN de Hanzi Writer.
                </div>
            </article>

            <article class="card">
                <h3 style="margin-top:0">Tu área de escritura</h3>

                <div class="writer-wrap">
                    <div id="hanzi-writer"
                        role="img"
                        aria-label="Área interactiva para practicar el carácter chino">
                    </div>
                </div>

                <p class="canvas-caption">
                    Dibuja cada trazo con el ratón o con el dedo en la pantalla.
                </p>

                <div class="button-grid">
                    <button type="button" id="quiz-button" class="btn-primary">
                        Empezar práctica
                    </button>
                    <button type="button" id="hint-button" class="btn-dark">
                        Mostrar pista
                    </button>
                    <button type="button" id="retry-button" class="btn-light">
                        Reintentar
                    </button>
                    <button type="button" id="show-button" class="btn-light">
                        Mostrar carácter
                    </button>
                </div>

                <div id="status" class="status" role="status" aria-live="polite">
                    Cargando los datos del carácter...
                </div>

                <p class="notice">
                    La validación compara tus trazos con el modelo de referencia.
                    No evalúa la belleza caligráfica como lo haría una persona.
                </p>
            </article>
        </section>
    @endif
</main>


@if ($selectedWord)
    <script src="https://cdn.jsdelivr.net/npm/hanzi-writer@3.7.3/dist/hanzi-writer.min.js"></script>

    <script>
document.addEventListener('DOMContentLoaded', function () {
    // Separar la palabra en caracteres chinos individuales.
    const word = @json($selectedWord?->hanzi ?? '');
    const characters = Array.from(word).filter(char =>
        /\p{Script=Han}/u.test(char)
    );

    const writerContainer = document.getElementById('hanzi-writer');
    const status = document.getElementById('status');
    const quizButton = document.getElementById('quiz-button');
    const hintButton = document.getElementById('hint-button');
    const retryButton = document.getElementById('retry-button');
    const showButton = document.getElementById('show-button');
    const animateButton = document.getElementById('animate-button');

    const buttons = [
        quizButton,
        hintButton,
        retryButton,
        showButton,
        animateButton
    ];

    let writer = null;
    let loaded = false;
    let quizActive = false;
    let currentIndex = 0;

    function setStatus(message, type = '') {
        status.textContent = message;
        status.className = 'status' + (type ? ' ' + type : '');
    }

    function enableButtons(enabled) {
        buttons.forEach(button => {
            if (button) {
                button.disabled = !enabled;
            }
        });
    }

    function cancelQuiz() {
        if (writer && quizActive) {
            writer.cancelQuiz();
        }

        quizActive = false;
    }

    function loadCharacter(index) {
        cancelQuiz();

        currentIndex = index;
        loaded = false;
        writer = null;
        enableButtons(false);

        if (!characters.length || index >= characters.length) {
            setStatus('No hay caracteres chinos para practicar.', 'error');
            return;
        }

        const character = characters[index];

        // Eliminar el dibujo anterior antes de crear el siguiente.
        writerContainer.replaceChildren();

        setStatus(
            'Cargando el carácter ' + (index + 1) +
            ' de ' + characters.length + ': ' + character + '...'
        );

        if (typeof window.HanziWriter === 'undefined') {
            setStatus(
                'No se pudo cargar Hanzi Writer. Comprueba tu conexión a Internet.',
                'error'
            );
            return;
        }

        try {
            writer = window.HanziWriter.create(
                'hanzi-writer',
                character,
                {
                    width: 300,
                    height: 300,
                    padding: 18,

                    showOutline: true,
                    showCharacter: false,

                    strokeAnimationSpeed: 1,
                    delayBetweenStrokes: 250,

                    strokeColor: '#17243b',
                    radicalColor: '#3157a4',
                    outlineColor: '#dce2ec',
                    drawingColor: '#c83d43',
                    drawingWidth: 8,

                    onLoadCharDataSuccess: function () {
                        loaded = true;
                        enableButtons(true);

                        setStatus(
                            'Carácter ' + (currentIndex + 1) +
                            ' de ' + characters.length + ': ' + character +
                            '. Pulsa «Empezar práctica» para escribirlo.',
                            'success'
                        );
                    },

                    onLoadCharDataError: function (reason) {
                        loaded = false;
                        enableButtons(false);

                        console.error(
                            'Error cargando los trazos de ' + character + ':',
                            reason
                        );

                        setStatus(
                            'No se pudieron cargar los trazos de ' +
                            character +
                            '. Comprueba la conexión y la consola del navegador.',
                            'error'
                        );
                    }
                }
            );
        } catch (error) {
            console.error(
                'Error al inicializar Hanzi Writer:',
                error
            );

            setStatus(
                'Error al iniciar la escritura. Consulta la consola del navegador.',
                'error'
            );
        }
    }

    function startQuiz() {
        if (!loaded || !writer) {
            setStatus('Espera a que se carguen los datos del carácter.');
            return;
        }

        cancelQuiz();

        quizActive = true;
        quizButton.disabled = true;

        writer.hideCharacter();

        setStatus(
            'Escribe ' + characters[currentIndex] +
            ' siguiendo el orden y la dirección correctos de los trazos.'
        );

        writer.quiz({
            showHintAfterMisses: 2,
            highlightOnComplete: true,

            onMistake: function (data) {
                setStatus(
                    'Trazo incorrecto. Inténtalo de nuevo. Errores acumulados: ' +
                    data.totalMistakes,
                    'error'
                );
            },

            onCorrectStroke: function (data) {
                setStatus(
                    '¡Correcto! Te quedan ' +
                    data.strokesRemaining +
                    ' trazos.'
                );
            },

            onComplete: function (data) {
                quizActive = false;
                quizButton.disabled = false;

                const completedCharacter = characters[currentIndex];

                if (currentIndex < characters.length - 1) {
                    const nextCharacter = characters[currentIndex + 1];

                    setStatus(
                        '¡' + completedCharacter +
                        ' completado! Errores: ' + data.totalMistakes +
                        '. Ahora sigue ' + nextCharacter + '.',
                        'success'
                    );

                    // Cargar el siguiente carácter de la palabra.
                    loadCharacter(currentIndex + 1);
                } else {
                    setStatus(
                        '¡Palabra completada! Has practicado los ' +
                        characters.length +
                        ' caracteres. Errores en el último carácter: ' +
                        data.totalMistakes + '.',
                        'success'
                    );
                }
            }
        });
    }

    quizButton.addEventListener('click', startQuiz);
    retryButton.addEventListener('click', startQuiz);

    hintButton.addEventListener('click', function () {
        if (!loaded || !writer) {
            return;
        }

        if (!quizActive) {
            setStatus(
                'Primero pulsa «Empezar práctica» para activar las pistas.'
            );
            return;
        }

        writer.showHint();

        setStatus(
            'Sigue la pista resaltada para completar el siguiente trazo.'
        );
    });

    showButton.addEventListener('click', function () {
        if (!loaded || !writer) {
            return;
        }

        cancelQuiz();
        quizButton.disabled = false;

        writer.showCharacter();

        setStatus(
            'Carácter de referencia visible. Pulsa «Empezar práctica» para intentarlo otra vez.'
        );
    });

    animateButton.addEventListener('click', function () {
        if (!loaded || !writer) {
            return;
        }

        cancelQuiz();
        quizButton.disabled = false;

        writer.hideCharacter();

        setStatus('Reproduciendo el orden de los trazos...');

        writer.animateCharacter({
            onComplete: function () {
                setStatus(
                    'Animación completada. Pulsa «Empezar práctica» para escribirlo.'
                );
            }
        });
    });

    enableButtons(false);

    if (characters.length > 0) {
        loadCharacter(0);
    } else {
        setStatus('No se encontró ningún carácter chino para practicar.', 'error');
    }
});
</script>
@endif

</body>
</html>
