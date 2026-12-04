
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gramática HSK {{ $level }} | Mandarin HSK Studio</title>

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

        .topbar {
            background: var(--navy);
            color: white;
        }

        .topbar-inner {
            max-width: 1180px;
            margin: auto;
            padding: 18px 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .brand {
            color: white;
            text-decoration: none;
            font-size: 20px;
            font-weight: bold;
        }

        .brand span { color: var(--gold); }

        nav { display: flex; gap: 20px; }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        .container {
            max-width: 1180px;
            margin: 45px auto;
            padding: 0 22px;
        }

        .heading h1 {
            color: var(--navy);
            margin-bottom: 8px;
            font-size: 32px;
        }

        .heading p {
            color: var(--muted);
            line-height: 1.6;
        }

        .levels {
            display: flex;
            gap: 12px;
            margin: 28px 0;
            flex-wrap: wrap;
        }

        .level {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 12px 20px;
            border: 1px solid var(--border);
            background: var(--white);
            color: var(--navy);
            border-radius: 9px;
            text-decoration: none;
            font-weight: bold;
        }

        .level.active {
            background: var(--navy);
            border-color: var(--navy);
            color: white;
        }

        .count {
            font-size: 12px;
            opacity: .75;
        }

        .lessons {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .lesson {
            display: block;
            padding: 23px;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 12px;
            text-decoration: none;
            color: var(--text);
            transition: .2s;
        }

        .lesson:hover {
            transform: translateY(-3px);
            border-color: var(--gold);
            box-shadow: 0 8px 22px rgba(20,40,63,.08);
        }

        .lesson-number {
            color: var(--gold);
            font-weight: bold;
            font-size: 13px;
        }

        .lesson h2 {
            color: var(--navy);
            font-size: 18px;
            line-height: 1.4;
            margin: 12px 0;
        }

        .lesson-arrow {
            color: var(--gold);
            font-size: 14px;
            font-weight: bold;
        }

        .empty {
            padding: 45px 20px;
            text-align: center;
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
        }

        .empty h2 { color: var(--navy); }

        @media (max-width: 850px) {
            .lessons { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 600px) {
            .lessons { grid-template-columns: 1fr; }
            .topbar-inner { flex-direction: column; }
            .container { margin-top: 28px; }
        }
    </style>
</head>

<body>

<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="{{ route('dashboard') }}">
            Mandarin <span>HSK</span> Studio
        </a>

        <nav>
            <a href="{{ route('vocabulary.index') }}">Vocabulario</a>
            <a href="{{ route('exercises.index') }}">Ejercicios</a>
            <a href="{{ route('strokes.index') }}">Escritura</a>
            <a href="{{ route('dashboard') }}">Inicio</a>
        </nav>
    </div>
</header>

<main class="container">

    <section class="heading">
        <h1>Gramática china</h1>
        <p>
            Estudia las estructuras gramaticales del nuevo temario HSK 3.0.
            Avanza lección por lección y aprende a construir oraciones en chino.
        </p>
    </section>

    <div class="levels">
        @foreach ([1, 2, 3] as $optionLevel)
            <a
                href="{{ route('grammar.index', ['level' => $optionLevel]) }}"
                class="level {{ $level === $optionLevel ? 'active' : '' }}"
            >
                HSK {{ $optionLevel }}

                <span class="count">
                    {{ $availableCounts[$optionLevel] }} lecciones
                </span>
            </a>
        @endforeach
    </div>

    @if ($lessons->isEmpty())
        <section class="empty">
            <h2>Contenido en preparación</h2>
            <p>
                Todavía no hay lecciones publicadas para este nivel.
                Estamos preparando el contenido para ofrecerte una experiencia
                de aprendizaje completa.
            </p>
        </section>
    @else
        <section class="lessons">
            @foreach ($lessons as $lesson)
                <a
                    href="{{ route('grammar.show', $lesson->slug) }}"
                    class="lesson"
                >
                    <div class="lesson-number">
                        LECCIÓN {{ $lesson->syllabus_number }}
                    </div>

                    <h2>{{ $lesson->title }}</h2>

                    <span class="lesson-arrow">
                        Estudiar lección →
                    </span>
                </a>
            @endforeach
        </section>
    @endif

</main>

</body>
</html>
