<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Resultados de gramática | Mandarin HSK</title>

    <style>
        :root {
            --bg: #10131c;
            --panel: #191e2b;
            --panel-light: #222a3a;
            --panel-dark: #141822;

            --gold: #e8bd62;
            --gold-light: #ffe5a1;

            --text: #f4f5f8;
            --muted: #aab2c3;

            --border: #343b4c;

            --success: #63d6a0;
            --success-dark: #2d8f68;

            --danger: #f07878;
            --danger-dark: #a84242;

            --warning: #e8bd62;
            --info: #78a9f0;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            min-height: 100vh;
            padding: 30px 18px 45px;

            background:
                radial-gradient(
                    circle at top center,
                    rgba(232, 189, 98, .055),
                    transparent 38%
                ),
                var(--bg);

            color: var(--text);

            font-family:
                "Segoe UI",
                Arial,
                sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button {
            font-family: inherit;
        }

        .container {
            width: 100%;
            max-width: 980px;
            margin: 0 auto;
        }


        /* =========================================================
           TOPBAR
        ========================================================= */

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;

            gap: 15px;

            margin-bottom: 18px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;

            color: var(--gold-light);

            font-size: 13px;
            font-weight: 800;
            letter-spacing: .5px;
        }

        .brand-mark {
            display: flex;
            align-items: center;
            justify-content: center;

            width: 34px;
            height: 34px;

            color: #171717;

            background: var(--gold);

            border-radius: 10px;

            font-size: 17px;
            font-weight: 900;
        }

        .top-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;

            padding: 9px 13px;

            color: var(--muted);

            background: rgba(25, 30, 43, .7);

            border: 1px solid var(--border);
            border-radius: 9px;

            font-size: 12px;
            font-weight: 700;

            transition:
                color .2s ease,
                border-color .2s ease,
                background .2s ease,
                transform .2s ease;
        }

        .top-link:hover {
            color: var(--gold-light);

            background: var(--panel);

            border-color: rgba(232, 189, 98, .35);

            transform: translateY(-1px);
        }


        /* =========================================================
           HERO
        ========================================================= */

        .hero {
            position: relative;
            overflow: hidden;

            padding: 44px 28px 38px;

            margin-bottom: 22px;

            text-align: center;

            background:
                linear-gradient(
                    145deg,
                    #20283a,
                    var(--panel)
                );

            border: 1px solid var(--border);
            border-radius: 22px;

            box-shadow:
                0 18px 45px rgba(0, 0, 0, .18);
        }

        .hero::before {
            content: "";

            position: absolute;

            width: 260px;
            height: 260px;

            top: -155px;
            right: -85px;

            border-radius: 50%;

            background:
                rgba(232, 189, 98, .07);

            pointer-events: none;
        }

        .hero::after {
            content: "";

            position: absolute;

            width: 180px;
            height: 180px;

            bottom: -130px;
            left: -70px;

            border-radius: 50%;

            background:
                rgba(99, 214, 160, .035);

            pointer-events: none;
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .eyebrow {
            color: var(--gold);

            font-size: 11px;
            font-weight: 800;

            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .hero h1 {
            margin: 11px 0 4px;

            font-size: clamp(24px, 5vw, 31px);
            line-height: 1.2;
        }

        .hero-description {
            max-width: 620px;

            margin: 8px auto 0;

            color: var(--muted);

            font-size: 14px;
            line-height: 1.6;
        }


        /* =========================================================
           SCORE
        ========================================================= */

        .score-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;

            margin: 28px auto 23px;
        }

        .score-circle {
            position: relative;

            display: flex;
            align-items: center;
            justify-content: center;

            width: 174px;
            height: 174px;

            border-radius: 50%;

            background:
                conic-gradient(
                    var(--gold) {{ max(0, min(100, (int) $summary['percentage'])) }}%,
                    #303849 {{ max(0, min(100, (int) $summary['percentage'])) }}% 100%
                );

            box-shadow:
                0 0 35px rgba(232, 189, 98, .08);
        }

        .score-circle::before {
            content: "";

            position: absolute;

            inset: 10px;

            background: var(--panel-dark);

            border-radius: 50%;

            border: 1px solid rgba(232, 189, 98, .10);
        }

        .score-content {
            position: relative;
            z-index: 1;

            text-align: center;
        }

        .percentage {
            display: block;

            color: var(--gold-light);

            font-size: 45px;
            font-weight: 900;

            line-height: 1;
        }

        .percentage-label {
            display: block;

            margin-top: 6px;

            color: var(--muted);

            font-size: 11px;
            font-weight: 700;

            letter-spacing: 1px;
            text-transform: uppercase;
        }


        /* =========================================================
           PERFORMANCE MESSAGE
        ========================================================= */

        .performance-message {
            max-width: 620px;

            margin: 0 auto 24px;

            padding: 12px 16px;

            color: var(--muted);

            background: rgba(16, 19, 28, .42);

            border: 1px solid var(--border);
            border-radius: 11px;

            font-size: 13px;
            line-height: 1.55;
        }

        .performance-message strong {
            color: var(--gold-light);
        }


        /* =========================================================
           MAIN STATS
        ========================================================= */

        .stats {
            display: grid;

            grid-template-columns:
                repeat(3, minmax(0, 1fr));

            gap: 11px;

            max-width: 680px;

            margin: 0 auto 27px;
        }

        .stat {
            padding: 16px 10px;

            background:
                rgba(16, 19, 28, .55);

            border: 1px solid var(--border);
            border-radius: 13px;

            transition:
                transform .2s ease,
                border-color .2s ease,
                background .2s ease;
        }

        .stat:hover {
            transform: translateY(-2px);

            background:
                rgba(16, 19, 28, .72);

            border-color:
                rgba(232, 189, 98, .25);
        }

        .stat-value {
            display: block;

            margin-bottom: 5px;

            font-size: 25px;
            font-weight: 900;
        }

        .stat-label {
            color: var(--muted);

            font-size: 11px;
            font-weight: 600;
        }

        .correct {
            color: var(--success);
        }

        .incorrect {
            color: var(--danger);
        }

        .total {
            color: var(--gold);
        }


        /* =========================================================
           BUTTONS
        ========================================================= */

        .actions {
            display: flex;
            align-items: center;
            justify-content: center;

            flex-wrap: wrap;

            gap: 10px;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;

            min-height: 44px;

            padding: 12px 20px;

            border-radius: 10px;

            font-size: 13px;
            font-weight: 800;

            transition:
                transform .2s ease,
                background .2s ease,
                border-color .2s ease,
                color .2s ease,
                box-shadow .2s ease;
        }

        .button-primary {
            color: #171717;

            background: var(--gold);

            border: 1px solid var(--gold);
        }

        .button-primary:hover {
            background: var(--gold-light);

            border-color: var(--gold-light);

            transform: translateY(-2px);

            box-shadow:
                0 8px 22px rgba(232, 189, 98, .13);
        }

        .button-secondary {
            color: var(--text);

            background: rgba(16, 19, 28, .45);

            border: 1px solid var(--border);
        }

        .button-secondary:hover {
            color: var(--gold-light);

            background: var(--panel-light);

            border-color:
                rgba(232, 189, 98, .3);

            transform: translateY(-2px);
        }


        /* =========================================================
           SECTIONS
        ========================================================= */

        .section {
            padding: 25px 27px;

            margin-bottom: 18px;

            background: var(--panel);

            border: 1px solid var(--border);
            border-radius: 18px;

            box-shadow:
                0 10px 30px rgba(0, 0, 0, .08);
        }

        .section-header {
            display: flex;
            align-items: flex-start;

            gap: 12px;

            margin-bottom: 18px;
        }

        .section-icon {
            display: flex;
            align-items: center;
            justify-content: center;

            width: 38px;
            height: 38px;

            flex-shrink: 0;

            color: var(--gold);

            background:
                rgba(232, 189, 98, .10);

            border:
                1px solid rgba(232, 189, 98, .20);

            border-radius: 10px;

            font-size: 17px;
        }

        .section h2 {
            margin: 1px 0 0;

            font-size: 18px;
        }

        .section-description {
            margin: 5px 0 0;

            color: var(--muted);

            font-size: 12px;
            line-height: 1.5;
        }


        /* =========================================================
           RESULT ITEMS
        ========================================================= */

        .result-list {
            display: flex;
            flex-direction: column;
        }

        .result-item {
            display: flex;
            align-items: center;

            gap: 18px;

            padding: 17px 3px;

            border-bottom:
                1px solid var(--border);
        }

        .result-item:first-child {
            padding-top: 5px;
        }

        .result-item:last-child {
            padding-bottom: 3px;

            border-bottom: none;
        }

        .result-main {
            flex: 1;
            min-width: 0;
        }

        .result-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;

            gap: 12px;
        }

        .result-name {
            min-width: 0;

            overflow: hidden;

            color: var(--text);

            font-size: 14px;
            font-weight: 700;

            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .result-percentage {
            flex-shrink: 0;

            color: var(--gold);

            font-size: 12px;
            font-weight: 800;
        }

        .result-detail {
            margin-top: 4px;

            color: var(--muted);

            font-size: 11px;
        }

        .result-score {
            min-width: 55px;

            color: var(--gold-light);

            font-size: 13px;
            font-weight: 800;

            text-align: right;
        }


        /* =========================================================
           SCORE BAR
        ========================================================= */

        .score-bar {
            width: 100%;
            height: 6px;

            margin-top: 9px;

            overflow: hidden;

            background: #303849;

            border-radius: 10px;
        }

        .score-fill {
            height: 100%;

            background:
                linear-gradient(
                    90deg,
                    #b88a37,
                    var(--gold-light)
                );

            border-radius: 10px;

            transition:
                width .7s ease;
        }

        .score-fill.good {
            background:
                linear-gradient(
                    90deg,
                    #358d69,
                    var(--success)
                );
        }

        .score-fill.warning {
            background:
                linear-gradient(
                    90deg,
                    #9d762e,
                    var(--gold)
                );
        }

        .score-fill.low {
            background:
                linear-gradient(
                    90deg,
                    #8e4040,
                    var(--danger)
                );
        }


        /* =========================================================
           REINFORCEMENT
        ========================================================= */

        .reinforcement-section {
            border-color:
                rgba(232, 189, 98, .22);

            background:
                linear-gradient(
                    145deg,
                    rgba(232, 189, 98, .055),
                    var(--panel)
                );
        }

        .reinforcement-list {
            display: grid;

            grid-template-columns:
                repeat(2, minmax(0, 1fr));

            gap: 10px;
        }

        .reinforcement-item {
            display: flex;
            align-items: center;
            justify-content: space-between;

            gap: 12px;

            padding: 13px 14px;

            background:
                rgba(16, 19, 28, .45);

            border:
                1px solid var(--border);

            border-radius: 11px;
        }

        .reinforcement-name {
            min-width: 0;

            color: var(--text);

            font-size: 12px;
            font-weight: 700;

            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .reinforcement-score {
            flex-shrink: 0;

            color: var(--danger);

            font-size: 12px;
            font-weight: 900;
        }

        .reinforcement-note {
            margin-top: 14px;

            color: var(--muted);

            font-size: 11px;
            line-height: 1.55;
        }

        .all-good {
            display: flex;
            align-items: center;

            gap: 10px;

            padding: 14px;

            color: var(--success);

            background:
                rgba(99, 214, 160, .055);

            border:
                1px solid rgba(99, 214, 160, .15);

            border-radius: 11px;

            font-size: 12px;
            font-weight: 700;
        }


        /* =========================================================
           EMPTY
        ========================================================= */

        .empty {
            padding: 20px;

            color: var(--muted);

            text-align: center;

            font-size: 13px;
        }


        /* =========================================================
           FOOTER
        ========================================================= */

        .footer {
            padding: 17px 10px 5px;

            color: var(--muted);

            font-size: 11px;

            text-align: center;
        }


        /* =========================================================
           RESPONSIVE
        ========================================================= */

        @media (max-width: 700px) {

            body {
                padding:
                    20px
                    12px
                    35px;
            }

            .topbar {
                align-items: flex-start;
            }

            .hero {
                padding:
                    35px
                    16px
                    30px;
            }

            .score-circle {
                width: 155px;
                height: 155px;
            }

            .percentage {
                font-size: 40px;
            }

            .section {
                padding:
                    21px
                    17px;
            }

            .reinforcement-list {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 520px) {

            .brand span {
                display: none;
            }

            .top-link {
                padding: 8px 10px;
            }

            .hero h1 {
                font-size: 23px;
            }

            .stats {
                gap: 7px;
            }

            .stat {
                padding:
                    14px
                    5px;
            }

            .stat-value {
                font-size: 21px;
            }

            .stat-label {
                font-size: 10px;
            }

            .actions {
                flex-direction: column;
            }

            .button {
                width: 100%;
            }

            .result-item {
                gap: 10px;
            }

            .result-heading {
                align-items: flex-start;
            }

            .result-name {
                white-space: normal;
            }

            .result-score {
                min-width: 48px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    {{-- =========================================================
         BARRA SUPERIOR
    ========================================================== --}}

    <div class="topbar">

        <a
            href="{{ route('grammar-exercises.index') }}"
            class="brand"
        >
            <span class="brand-mark">文</span>

            <span>Mandarin HSK</span>
        </a>

        <a
            href="{{ route('grammar-exercises.index') }}"
            class="top-link"
        >
            ← Nueva práctica
        </a>

    </div>


    {{-- =========================================================
         RESUMEN PRINCIPAL
    ========================================================== --}}

    @php

        $percentage = (int) (
            $summary['percentage'] ?? 0
        );

        $percentage = max(
            0,
            min(100, $percentage)
        );

        $total = (int) (
            $summary['total'] ?? 0
        );

        $correct = (int) (
            $summary['correct'] ?? 0
        );

        $incorrect = (int) (
            $summary['incorrect'] ?? 0
        );

        if ($percentage >= 90) {

            $performanceTitle = 'Excelente trabajo';

            $performanceText =
                'Tienes un dominio muy sólido de los contenidos practicados.';

        } elseif ($percentage >= 80) {

            $performanceTitle = 'Muy buen resultado';

            $performanceText =
                'La mayoría de las estructuras gramaticales están bien consolidadas.';

        } elseif ($percentage >= 70) {

            $performanceTitle = 'Buen progreso';

            $performanceText =
                'Vas por buen camino. Conviene reforzar algunos contenidos antes de avanzar.';

        } elseif ($percentage >= 60) {

            $performanceTitle = 'Necesitas un poco más de práctica';

            $performanceText =
                'Ya tienes parte de la base, pero algunas reglas todavía necesitan refuerzo.';

        } else {

            $performanceTitle = 'Conviene reforzar la base';

            $performanceText =
                'No pasa nada: esta sesión sirve precisamente para detectar qué reglas debemos practicar más.';
        }

    @endphp


    <section class="hero">

        <div class="hero-content">

            <div class="eyebrow">
                Sesión completada
            </div>

            <h1>
                Resultados de tu práctica
            </h1>

            <p class="hero-description">
                Has terminado todas las preguntas de esta sesión.
            </p>


            {{-- Puntuación circular --}}

            <div class="score-wrapper">

                <div class="score-circle">

                    <div class="score-content">

                        <span class="percentage">
                            {{ $percentage }}%
                        </span>

                        <span class="percentage-label">
                            precisión
                        </span>

                    </div>

                </div>

            </div>


            {{-- Mensaje según rendimiento --}}

            <div class="performance-message">

                <strong>
                    {{ $performanceTitle }}
                </strong>

                <br>

                {{ $performanceText }}

            </div>


            {{-- Estadísticas principales --}}

            <div class="stats">

                <div class="stat">

                    <span class="stat-value correct">
                        {{ $correct }}
                    </span>

                    <span class="stat-label">
                        Correctas
                    </span>

                </div>


                <div class="stat">

                    <span class="stat-value incorrect">
                        {{ $incorrect }}
                    </span>

                    <span class="stat-label">
                        Incorrectas
                    </span>

                </div>


                <div class="stat">

                    <span class="stat-value total">
                        {{ $total }}
                    </span>

                    <span class="stat-label">
                        Preguntas
                    </span>

                </div>

            </div>


            {{-- Acciones --}}

            <div class="actions">

                <a
                    href="{{ route('grammar-exercises.index') }}"
                    class="button button-primary"
                >
                    Practicar nuevamente
                </a>

                <a
                    href="/"
                    class="button button-secondary"
                >
                    Volver al inicio
                </a>

            </div>

        </div>

    </section>


    {{-- =========================================================
         REFUERZO
    ========================================================== --}}

    @php

        $reinforcement = [];

        foreach (($summary['by_lesson'] ?? []) as $lesson) {

            $lessonTotal = (int) (
                $lesson['total'] ?? 0
            );

            $lessonCorrect = (int) (
                $lesson['correct'] ?? 0
            );

            if ($lessonTotal <= 0) {
                continue;
            }

            $lessonPercentage = (int) round(
                ($lessonCorrect / $lessonTotal) * 100
            );

            if ($lessonPercentage < 70) {

                $reinforcement[] = [
                    'name' => $lesson['title'] ?? 'Lección',
                    'score' => $lessonPercentage,
                    'kind' => 'Lección',
                ];
            }
        }

        foreach (($summary['by_type'] ?? []) as $type) {

            $typeTotal = (int) (
                $type['total'] ?? 0
            );

            $typeCorrect = (int) (
                $type['correct'] ?? 0
            );

            if ($typeTotal <= 0) {
                continue;
            }

            $typePercentage = (int) round(
                ($typeCorrect / $typeTotal) * 100
            );

            if ($typePercentage < 70) {

                $reinforcement[] = [
                    'name' => $type['label'] ?? 'Modalidad',
                    'score' => $typePercentage,
                    'kind' => 'Modalidad',
                ];
            }
        }

    @endphp


    <section class="section reinforcement-section">

        <div class="section-header">

            <div class="section-icon">
                ↻
            </div>

            <div>

                <h2>
                    Necesita refuerzo
                </h2>

                <p class="section-description">
                    Contenidos con un rendimiento inferior al 70% en esta sesión.
                </p>

            </div>

        </div>


        @if(count($reinforcement) > 0)

            <div class="reinforcement-list">

                @foreach($reinforcement as $item)

                    <div class="reinforcement-item">

                        <div class="reinforcement-name">

                            <span
                                style="
                                    display:block;
                                    color:var(--muted);
                                    font-size:9px;
                                    margin-bottom:3px;
                                    text-transform:uppercase;
                                    letter-spacing:.7px;
                                "
                            >
                                {{ $item['kind'] }}
                            </span>

                            {{ $item['name'] }}

                        </div>

                        <div class="reinforcement-score">
                            {{ $item['score'] }}%
                        </div>

                    </div>

                @endforeach

            </div>

            <p class="reinforcement-note">
                Estos resultados no significan que hayas fallado el contenido.
                Simplemente indican qué áreas conviene practicar nuevamente
                para consolidar la regla gramatical.
            </p>

        @else

            <div class="all-good">
                ✓
                <span>
                    No hay contenidos por debajo del 70%.
                    Tu rendimiento fue sólido en las áreas evaluadas.
                </span>
            </div>

        @endif

    </section>


    {{-- =========================================================
         RESULTADOS POR LECCIÓN
    ========================================================== --}}

    <section class="section">

        <div class="section-header">

            <div class="section-icon">
                书
            </div>

            <div>

                <h2>
                    Resultados por lección
                </h2>

                <p class="section-description">
                    Tu rendimiento en cada contenido gramatical.
                </p>

            </div>

        </div>


        <div class="result-list">

            @forelse($summary['by_lesson'] ?? [] as $lesson)

                @php

                    $lessonTotal = (int) (
                        $lesson['total'] ?? 0
                    );

                    $lessonCorrect = (int) (
                        $lesson['correct'] ?? 0
                    );

                    $lessonPercentage = $lessonTotal > 0
                        ? (int) round(
                            ($lessonCorrect / $lessonTotal) * 100
                        )
                        : 0;

                    $lessonPercentage = max(
                        0,
                        min(100, $lessonPercentage)
                    );

                    if ($lessonPercentage >= 80) {
                        $fillClass = 'good';
                    } elseif ($lessonPercentage >= 60) {
                        $fillClass = 'warning';
                    } else {
                        $fillClass = 'low';
                    }

                @endphp


                <div class="result-item">

                    <div class="result-main">

                        <div class="result-heading">

                            <div class="result-name">
                                {{ $lesson['title'] ?? 'Lección' }}
                            </div>

                            <div class="result-percentage">
                                {{ $lessonPercentage }}%
                            </div>

                        </div>

                        <div class="result-detail">
                            {{ $lessonCorrect }} correctas de {{ $lessonTotal }}
                        </div>

                        <div class="score-bar">

                            <div
                                class="score-fill {{ $fillClass }}"
                                style="width:{{ $lessonPercentage }}%"
                            ></div>

                        </div>

                    </div>


                    <div class="result-score">
                        {{ $lessonCorrect }}/{{ $lessonTotal }}
                    </div>

                </div>

            @empty

                <div class="empty">
                    No hay resultados por lección disponibles.
                </div>

            @endforelse

        </div>

    </section>


    {{-- =========================================================
         RESULTADOS POR MODALIDAD
    ========================================================== --}}

    <section class="section">

        <div class="section-header">

            <div class="section-icon">
                练
            </div>

            <div>

                <h2>
                    Resultados por modalidad
                </h2>

                <p class="section-description">
                    Descubre qué tipos de ejercicios dominas mejor.
                </p>

            </div>

        </div>


        <div class="result-list">

            @forelse($summary['by_type'] ?? [] as $type)

                @php

                    $typeTotal = (int) (
                        $type['total'] ?? 0
                    );

                    $typeCorrect = (int) (
                        $type['correct'] ?? 0
                    );

                    $typePercentage = $typeTotal > 0
                        ? (int) round(
                            ($typeCorrect / $typeTotal) * 100
                        )
                        : 0;

                    $typePercentage = max(
                        0,
                        min(100, $typePercentage)
                    );

                    if ($typePercentage >= 80) {
                        $fillClass = 'good';
                    } elseif ($typePercentage >= 60) {
                        $fillClass = 'warning';
                    } else {
                        $fillClass = 'low';
                    }

                @endphp


                <div class="result-item">

                    <div class="result-main">

                        <div class="result-heading">

                            <div class="result-name">
                                {{ $type['label'] ?? 'Modalidad' }}
                            </div>

                            <div class="result-percentage">
                                {{ $typePercentage }}%
                            </div>

                        </div>

                        <div class="result-detail">
                            {{ $typeCorrect }} correctas de {{ $typeTotal }}
                        </div>

                        <div class="score-bar">

                            <div
                                class="score-fill {{ $fillClass }}"
                                style="width:{{ $typePercentage }}%"
                            ></div>

                        </div>

                    </div>


                    <div class="result-score">
                        {{ $typeCorrect }}/{{ $typeTotal }}
                    </div>

                </div>

            @empty

                <div class="empty">
                    No hay resultados por modalidad disponibles.
                </div>

            @endforelse

        </div>

    </section>


    {{-- =========================================================
         FOOTER
    ========================================================== --}}

    <div class="footer">
        Mandarin HSK · Sistema de práctica de gramática HSK 3.0
    </div>

</div>

</body>
</html>