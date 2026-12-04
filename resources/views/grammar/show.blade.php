
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $grammarPoint->title }} | Mandarin HSK Studio</title>

    <style>
        :root {
            --navy: #14283f;
            --gold: #c69b45;
            --background: #f4f6f9;
            --white: #ffffff;
            --text: #263445;
            --muted: #718096;
            --border: #e2e8f0;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--background);
            color: var(--text);
            font-family: Arial, sans-serif;
        }

        header {
            background: var(--navy);
            padding: 18px 22px;
        }

        header a {
            max-width: 1100px;
            display: block;
            margin: auto;
            color: white;
            text-decoration: none;
            font-weight: bold;
            font-size: 20px;
        }

        header span { color: var(--gold); }

        .container {
            max-width: 900px;
            margin: 42px auto;
            padding: 0 22px;
        }

        .back {
            color: var(--navy);
            text-decoration: none;
            font-weight: bold;
        }

        .lesson {
            background: white;
            margin-top: 24px;
            padding: 35px;
            border: 1px solid var(--border);
            border-radius: 13px;
        }

        .number {
            color: var(--gold);
            font-weight: bold;
            font-size: 13px;
        }

        h1 { color: var(--navy); line-height: 1.35; }

        h2 {
            color: var(--navy);
            font-size: 19px;
            margin-top: 30px;
        }

        .content {
            line-height: 1.85;
            white-space: pre-line;
        }

        .structure {
            background: #f4f6f9;
            border-left: 4px solid var(--gold);
            padding: 17px;
            border-radius: 5px;
            line-height: 1.7;
        }

        .navigation {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-top: 24px;
        }

        .navigation a {
            background: var(--navy);
            color: white;
            text-decoration: none;
            padding: 13px 18px;
            border-radius: 7px;
            font-size: 14px;
        }

        .navigation a:hover { background: #203e5e; }

        @media (max-width: 600px) {
            .lesson { padding: 22px; }
            .navigation { flex-direction: column; }
        }
    </style>
</head>

<body>

<header>
    <a href="{{ route('dashboard') }}">
        Mandarin <span>HSK</span> Studio
    </a>
</header>

<main class="container">

    <a
        class="back"
        href="{{ route('grammar.index', ['level' => $grammarPoint->source_level]) }}"
    >
        ← Volver a gramática HSK {{ $grammarPoint->source_level }}
    </a>

    <article class="lesson">

        <div class="number">
            HSK {{ $grammarPoint->source_level }}
            · LECCIÓN {{ $grammarPoint->syllabus_number }}
        </div>

        <h1>{{ $grammarPoint->title }}</h1>

        <h2>Explicación</h2>
        <div class="content">{{ $grammarPoint->explanation_es }}</div>

        <h2>Estructura gramatical</h2>
        <div class="structure">{{ $grammarPoint->structure }}</div>

        <h2>Uso y observaciones</h2>
        <div class="content">{{ $grammarPoint->usage_notes }}</div>

        <h2>Errores frecuentes</h2>
        <div class="content">{{ $grammarPoint->common_mistakes }}</div>

    </article>

    <nav class="navigation">
        @if ($previousLesson)
            <a href="{{ route('grammar.show', $previousLesson->slug) }}">
                ← Lección anterior
            </a>
        @else
            <span></span>
        @endif

        @if ($nextLesson)
            <a href="{{ route('grammar.show', $nextLesson->slug) }}">
                Siguiente lección →
            </a>
        @endif
    </nav>

</main>

</body>
</html>
