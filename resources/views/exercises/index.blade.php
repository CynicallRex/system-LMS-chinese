<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Práctica HSK 3.0</title>

    <style>
        :root {
            --bg: #10131c;
            --panel: #191e2b;
            --panel-light: #222a3a;
            --gold: #e8bd62;
            --gold-light: #ffe5a1;
            --text: #f4f5f8;
            --muted: #aab2c3;
            --border: rgba(255, 255, 255, .09);
            --danger: #ff7777;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background:
                radial-gradient(ellipse at top left, #28283b 0%, transparent 45%),
                var(--bg);
            color: var(--text);
            font-family: "Segoe UI", Arial, sans-serif;
        }

        .page {
            width: min(1100px, calc(100% - 32px));
            margin: 0 auto;
            padding: 32px 0 60px;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 36px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            display: grid;
            place-items: center;
            width: 46px;
            height: 46px;
            border: 1px solid rgba(232, 189, 98, .45);
            border-radius: 14px;
            color: var(--gold);
            font-size: 25px;
            background: rgba(232, 189, 98, .08);
        }

        .brand-name {
            margin: 0;
            font-size: 18px;
            font-weight: 750;
        }

        .brand-subtitle {
            margin: 4px 0 0;
            color: var(--muted);
            font-size: 12px;
        }

        .back-link {
            color: var(--muted);
            text-decoration: none;
            font-size: 14px;
        }

        .back-link:hover {
            color: var(--gold-light);
        }

        .hero {
            margin-bottom: 28px;
        }

        .eyebrow {
            margin: 0 0 10px;
            color: var(--gold);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        h1 {
            margin: 0;
            font-size: clamp(28px, 5vw, 42px);
            letter-spacing: -1px;
        }

        .hero-description {
            max-width: 650px;
            margin: 12px 0 0;
            color: var(--muted);
            line-height: 1.7;
        }

        .content-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.5fr) minmax(260px, .8fr);
            gap: 22px;
            align-items: start;
        }

        .panel {
            padding: 26px;
            background: rgba(25, 30, 43, .94);
            border: 1px solid var(--border);
            border-radius: 20px;
            box-shadow: 0 18px 50px rgba(0, 0, 0, .16);
        }

        .panel-heading {
            margin: 0;
            font-size: 20px;
        }

        .panel-description {
            margin: 8px 0 24px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.6;
        }

        .field {
            margin-bottom: 24px;
        }

        .field-label {
            display: block;
            margin-bottom: 10px;
            font-size: 13px;
            font-weight: 700;
        }

        .level-options {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
        }

        .level-option {
            position: relative;
        }

        .level-option input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .level-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            padding: 17px 8px;
            background: var(--panel-light);
            border: 1px solid var(--border);
            border-radius: 13px;
            cursor: pointer;
            transition: .2s ease;
        }

        .level-number {
            font-size: 23px;
            font-weight: 800;
        }

        .level-caption {
            color: var(--muted);
            font-size: 11px;
        }

        .level-option input:checked + .level-card {
            color: var(--gold-light);
            background: rgba(232, 189, 98, .10);
            border-color: var(--gold);
        }

        .level-option input:focus-visible + .level-card {
            outline: 2px solid white;
            outline-offset: 3px;
        }

        .select-control,
        .number-control {
            width: 100%;
            padding: 13px 14px;
            color: var(--text);
            background: #111622;
            border: 1px solid var(--border);
            border-radius: 11px;
            outline: none;
            font: inherit;
        }

        .select-control:focus,
        .number-control:focus {
            border-color: var(--gold);
        }

        .select-control option {
            background: #191e2b;
        }

        .field-help {
            display: block;
            margin-top: 8px;
            color: var(--muted);
            font-size: 12px;
        }

        .error-message {
            margin-top: 8px;
            color: var(--danger);
            font-size: 13px;
        }

        .start-button {
            display: block;
            width: 100%;
            padding: 15px 18px;
            color: #17140d;
            background: linear-gradient(135deg, var(--gold-light), var(--gold));
            border: 0;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
            transition: transform .2s, filter .2s;
        }

        .start-button:hover {
            filter: brightness(1.07);
            transform: translateY(-1px);
        }

        .info-card {
            margin-bottom: 14px;
            padding: 18px;
            background: var(--panel-light);
            border: 1px solid var(--border);
            border-radius: 14px;
        }

        .info-icon {
            margin-bottom: 12px;
            font-size: 23px;
        }

        .info-title {
            margin: 0 0 7px;
            font-size: 14px;
        }

        .info-text {
            margin: 0;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
        }

        .level-summary {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 11px 0;
            border-bottom: 1px solid var(--border);
            font-size: 13px;
        }

        .level-summary:last-child {
            border-bottom: 0;
        }

        .level-summary span:first-child {
            color: var(--muted);
        }

        .level-summary strong {
            color: var(--gold-light);
        }

        .footer-note {
            margin-top: 24px;
            color: var(--muted);
            text-align: center;
            font-size: 12px;
        }

        @media (max-width: 760px) {
            .content-grid {
                grid-template-columns: 1fr;
            }

            .panel {
                padding: 20px;
            }

            .topbar {
                margin-bottom: 28px;
            }
        }

        @media (max-width: 420px) {
            .page {
                width: min(100% - 22px, 1100px);
                padding-top: 20px;
            }

            .brand-subtitle {
                font-size: 10px;
            }

            .back-link {
                font-size: 12px;
            }

            .level-caption {
                font-size: 10px;
            }
        }

        .exercise-types {
    display: grid;
    gap: 10px;
}

.type-option {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px;
    background: #222a3a;
    border: 1px solid rgba(255, 255, 255, .09);
    border-radius: 11px;
    cursor: pointer;
}

.type-option:has(input:checked) {
    border-color: #e8bd62;
    background: rgba(232, 189, 98, .08);
}

.type-option input {
    width: 17px;
    height: 17px;
    accent-color: #e8bd62;
    flex-shrink: 0;
}

.type-option span {
    display: grid;
    gap: 4px;
}

.type-option small {
    color: #aab2c3;
    font-size: 12px;
}
    </style>
</head>
<body>
    <main class="page">
        <header class="topbar">
            <div class="brand">
                <div class="brand-icon">文</div>
                <div>
                    <p class="brand-name">Mandarin HSK</p>
                    <p class="brand-subtitle">HSK 3.0 · Versión 2025</p>
                </div>
            </div>

            <a href="{{ route('dashboard') }}" class="back-link">
                ← Volver al inicio
            </a>
        </header>

        <section class="hero">
            <p class="eyebrow">Centro de práctica</p>
            <h1>Entrena tu chino.</h1>
            <p class="hero-description">
                Configura una sesión a tu medida. Elige tu nivel, el tipo
                de desafío y la cantidad de preguntas. Recibirás una
                corrección inmediata después de cada respuesta.
            </p>
        </section>

        <div class="content-grid">
            <section class="panel">
                <h2 class="panel-heading">Configurar ejercicio</h2>
                <p class="panel-description">
                    Personaliza tu práctica antes de comenzar.
                </p>

                @if (session('info'))
                    <p class="panel-description">{{ session('info') }}</p>
                @endif

                @if ($errors->any())
                    <div class="error-message" role="alert">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('exercises.start') }}">
                    @csrf

                    <div class="field">
                        <label class="field-label">1. Selecciona el nivel HSK</label>

                        <div class="level-options">
                            @foreach ([1, 2, 3] as $level)
                                <label class="level-option">
                                    <input
                                        type="radio"
                                        name="level"
                                        value="{{ $level }}"
                                        {{ (int) old('level', 1) === $level ? 'checked' : '' }}
                                        required
                                    >

                                    <span class="level-card">
                                        <span class="level-number">{{ $level }}</span>
                                        <span class="level-caption">
                                            {{ [1 => 'Inicial', 2 => 'Básico', 3 => 'Intermedio'][$level] }}
                                        </span>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="field">
    <span class="field-label">2. Tipos de ejercicio</span>

    <div class="exercise-types">
        <label class="type-option">
            <input
                type="checkbox"
                name="types[]"
                value="all"
                id="all-types"
                {{ in_array('all', old('types', ['hanzi_meaning'])) ? 'checked' : '' }}
            >
            <span>
                <strong>Todos los tipos</strong>
                <small>Combina los cuatro ejercicios</small>
            </span>
        </label>

        @foreach ($types as $key => $label)
            <label class="type-option">
                <input
                    type="checkbox"
                    name="types[]"
                    value="{{ $key }}"
                    class="individual-type"
                    {{ in_array($key, old('types', ['hanzi_meaning'])) ? 'checked' : '' }}
                >
                <span>{{ $label }}</span>
            </label>
        @endforeach
    </div>
</div>

                    <div class="field">
                        <label for="count" class="field-label">
                            3. Número de preguntas
                        </label>

                        <input
                            id="count"
                            type="number"
                            name="count"
                            class="number-control"
                            min="1"
                            max="100"
                            value="{{ old('count', 10) }}"
                            required
                        >

                        <span class="field-help">
                            Puedes elegir entre 1 y 100 preguntas.
                        </span>
                    </div>

                    <button type="submit" class="start-button">
                        Comenzar práctica →
                    </button>
                </form>
            </section>

            <aside>
                <section class="panel" style="margin-bottom: 18px;">
                    <h2 class="panel-heading">Tu práctica</h2>
                    <p class="panel-description">
                        Así funcionará la sesión que estás configurando.
                    </p>

                    <div class="info-card">
                        <div class="info-icon">🎯</div>
                        <h3 class="info-title">Una pregunta a la vez</h3>
                        <p class="info-text">
                            Cuatro opciones para elegir la respuesta correcta.
                        </p>
                    </div>

                    <div class="info-card">
                        <div class="info-icon">⚡</div>
                        <h3 class="info-title">Corrección inmediata</h3>
                        <p class="info-text">
                            Sabrás si acertaste y verás el hanzi, el pinyin
                            y el significado de la palabra.
                        </p>
                    </div>

                    <div class="info-card">
                        <div class="info-icon">📊</div>
                        <h3 class="info-title">Resultado final</h3>
                        <p class="info-text">
                            Al terminar, podrás consultar tus aciertos,
                            errores y porcentaje de respuestas correctas.
                        </p>
                    </div>
                </section>

                <section class="panel">
                    <h2 class="panel-heading">Vocabulario disponible</h2>
                    <p class="panel-description">
                        Palabras registradas en cada nivel.
                    </p>

                    @foreach ([1, 2, 3] as $level)
                        <div class="level-summary">
                            <span>HSK {{ $level }}</span>
                            <strong>
                                {{ number_format($vocabularyCounts[$level] ?? 0) }} palabras
                            </strong>
                        </div>
                    @endforeach
                </section>
            </aside>
        </div>

        <p class="footer-note">
            Práctica libre · No se guardan respuestas ni progreso en la base de datos.
        </p>
    </main>

    <script>
    const allTypes = document.getElementById('all-types');
    const individualTypes = document.querySelectorAll('.individual-type');

    allTypes.addEventListener('change', () => {
        individualTypes.forEach((checkbox) => {
            checkbox.checked = false;
        });
    });

    individualTypes.forEach((checkbox) => {
        checkbox.addEventListener('change', () => {
            if (checkbox.checked) {
                allTypes.checked = false;
            }

            if (![...individualTypes].some(item => item.checked)) {
                allTypes.checked = true;
            }
        });
    });
</script>

</body>
</html>