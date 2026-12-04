
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mandarin HSK Studio | Panel principal</title>

    <style>
        :root {
            --bg: #10131c;
            --panel: #191e2b;
            --panel-light: #222a3a;
            --gold: #e8bd62;
            --gold-light: #ffe5a1;
            --text: #f4f5f8;
            --muted: #aab2c3;
            --border: #343b4c;
            --success: #63d6a0;
            --blue: #85a9df;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            position: relative;
            min-height: 100vh;
            margin: 0;
            overflow-x: hidden;
            color: var(--text);
            background:
                radial-gradient(ellipse at 15% 5%, rgba(232,189,98,.08), transparent 35%),
                radial-gradient(ellipse at 90% 35%, rgba(91,116,173,.09), transparent 38%),
                var(--bg);
            font-family: "Segoe UI", Arial, sans-serif;
            line-height: 1.6;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            opacity: .13;
            background-image:
                linear-gradient(rgba(255,255,255,.025) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.025) 1px, transparent 1px);
            background-size: 45px 45px;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        /* Iluminación ambiental del cursor */

        .cursor-light {
            position: fixed;
            z-index: 0;
            top: 0;
            left: 0;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            pointer-events: none;
            background: radial-gradient(
                circle,
                rgba(232,189,98,.075) 0%,
                rgba(232,189,98,.025) 35%,
                transparent 70%
            );
            transform: translate(-50%, -50%);
            will-change: transform;
        }

        /* Cabecera */

        .topbar {
            position: relative;
            z-index: 5;
            padding: 15px 24px;
            background: rgba(16,19,28,.84);
            border-bottom: 1px solid rgba(232,189,98,.2);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
        }

        .topbar-inner {
            width: min(1180px, 100%);
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 13px;
            font-size: 18px;
            font-weight: 800;
            letter-spacing: .2px;
        }

        .brand-mark {
            display: grid;
            place-items: center;
            width: 44px;
            height: 44px;
            border: 1px solid rgba(255,229,161,.4);
            border-radius: 13px;
            color: #171717;
            background: linear-gradient(145deg, var(--gold-light), #c99a42);
            box-shadow: 0 0 22px rgba(232,189,98,.18);
            font-size: 24px;
        }

        .topbar-note {
            color: var(--muted);
            font-size: 12px;
            letter-spacing: .5px;
        }

        /* Contenido */

        .container {
            position: relative;
            z-index: 1;
            width: min(1180px, calc(100% - 36px));
            margin: auto;
            padding: 48px 0 65px;
        }

        .welcome {
            position: relative;
            overflow: hidden;
            padding: 38px;
            margin-bottom: 27px;
            background: linear-gradient(
                120deg,
                rgba(34,42,58,.95),
                rgba(25,30,43,.88)
            );
            border: 1px solid var(--border);
            border-radius: 22px;
            box-shadow: 0 15px 45px rgba(0,0,0,.15);
            animation: fade-up .7s ease both;
        }

        .welcome::after {
            content: "汉";
            position: absolute;
            top: -48px;
            right: 45px;
            color: rgba(232,189,98,.055);
            font-size: 230px;
            font-weight: 800;
            line-height: 1;
            pointer-events: none;
        }

        .eyebrow {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 9px;
            color: var(--gold);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2.5px;
            text-transform: uppercase;
        }

        .eyebrow::before {
            content: "";
            width: 22px;
            height: 2px;
            background: var(--gold);
            box-shadow: 0 0 10px var(--gold);
        }

        h1 {
            position: relative;
            z-index: 1;
            margin: 12px 0 10px;
            font-size: clamp(29px, 4vw, 43px);
            line-height: 1.2;
            letter-spacing: -1.2px;
        }

        .welcome h1 span {
            color: var(--gold-light);
        }

        .intro {
            position: relative;
            z-index: 1;
            max-width: 730px;
            margin: 0;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.9;
        }

        /* Estadísticas */

        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
            margin: 25px 0 39px;
        }

        .stat {
            position: relative;
            overflow: hidden;
            padding: 20px 22px;
            background: rgba(25,30,43,.92);
            border: 1px solid var(--border);
            border-radius: 15px;
            transition: border-color .3s, transform .3s, box-shadow .3s;
            animation: fade-up .7s ease both;
        }

        .stat:nth-child(2) {
            animation-delay: .1s;
        }

        .stat:nth-child(3) {
            animation-delay: .2s;
        }

        .stat:hover {
            transform: translateY(-4px);
            border-color: rgba(232,189,98,.5);
            box-shadow: 0 10px 30px rgba(232,189,98,.07);
        }

        .stat-label {
            color: var(--muted);
            font-size: 12px;
        }

        .stat-value {
            margin-top: 5px;
            color: var(--gold-light);
            font-size: 29px;
            font-weight: 850;
            line-height: 1.3;
        }

        .stat-decoration {
            position: absolute;
            top: 12px;
            right: 18px;
            color: rgba(232,189,98,.15);
            font-size: 30px;
        }

        /* Secciones */

        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin: 35px 0 17px;
        }

        .section-heading h2 {
            margin: 0;
            font-size: 20px;
            font-weight: 750;
        }

        .section-heading h2 span {
            color: var(--gold);
        }

        .section-caption {
            color: var(--muted);
            font-size: 11px;
        }

        /* Tarjetas */

        .grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 17px;
        }

        .card {
            --mouse-x: 50%;
            --mouse-y: 50%;

            position: relative;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            min-width: 0;
            min-height: 245px;
            overflow: hidden;
            padding: 23px;
            background: linear-gradient(
                145deg,
                rgba(34,42,58,.97),
                rgba(25,30,43,.98)
            );
            border: 1px solid var(--border);
            border-radius: 17px;
            transition:
                transform .35s cubic-bezier(.2,.8,.2,1),
                border-color .35s,
                box-shadow .35s;
            animation: fade-up .65s ease both;
        }

        .card::before {
            content: "";
            position: absolute;
            inset: 0;
            opacity: 0;
            pointer-events: none;
            background: radial-gradient(
                320px circle at var(--mouse-x) var(--mouse-y),
                rgba(232,189,98,.13),
                transparent 65%
            );
            transition: opacity .3s;
        }

        .card::after {
            content: "";
            position: absolute;
            top: 0;
            left: -120%;
            width: 65%;
            height: 100%;
            pointer-events: none;
            background: linear-gradient(
                110deg,
                transparent,
                rgba(255,255,255,.035),
                transparent
            );
            transform: skewX(-20deg);
        }

        a.card:hover {
            transform: translateY(-7px);
            border-color: rgba(232,189,98,.65);
            box-shadow:
                0 16px 38px rgba(0,0,0,.3),
                0 0 25px rgba(232,189,98,.08);
        }

        a.card:hover::before {
            opacity: 1;
        }

        a.card:hover::after {
            left: 150%;
            transition: left .8s ease;
        }

        a.card:focus-visible {
            outline: 3px solid var(--gold);
            outline-offset: 4px;
        }

        .card:nth-child(2) { animation-delay: .06s; }
        .card:nth-child(3) { animation-delay: .12s; }
        .card:nth-child(4) { animation-delay: .18s; }
        .card:nth-child(5) { animation-delay: .24s; }
        .card:nth-child(6) { animation-delay: .30s; }
        .card:nth-child(7) { animation-delay: .36s; }
        .card:nth-child(8) { animation-delay: .42s; }
        .card:nth-child(9) { animation-delay: .48s; }

        .card-icon {
            position: relative;
            z-index: 1;
            display: grid;
            place-items: center;
            width: 51px;
            height: 51px;
            margin-bottom: 15px;
            color: var(--gold-light);
            background: rgba(232,189,98,.10);
            border: 1px solid rgba(232,189,98,.25);
            border-radius: 14px;
            font-size: 25px;
            transition:
                transform .35s,
                background .35s,
                box-shadow .35s;
        }

        a.card:hover .card-icon {
            transform: translateY(-3px) rotate(-5deg) scale(1.07);
            background: rgba(232,189,98,.17);
            box-shadow: 0 0 20px rgba(232,189,98,.15);
        }

        .card h3 {
            position: relative;
            z-index: 1;
            margin: 0 0 8px;
            font-size: 16px;
            font-weight: 750;
        }

        .card p {
            position: relative;
            z-index: 1;
            flex: 1;
            margin: 0 0 20px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.85;
        }

        .card-link {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 7px;
            color: var(--gold);
            font-size: 12px;
            font-weight: 800;
            transition: gap .25s, color .25s;
        }

        a.card:hover .card-link {
            gap: 13px;
            color: var(--gold-light);
        }

        /* Estados */

        .status {
            position: relative;
            z-index: 1;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 9px;
            margin-bottom: 12px;
            color: #aab2c3;
            background: rgba(170,178,195,.08);
            border: 1px solid rgba(170,178,195,.16);
            border-radius: 30px;
            font-size: 10px;
            font-weight: 750;
            letter-spacing: .3px;
        }

        .status-active {
            color: var(--success);
            background: rgba(99,214,160,.08);
            border-color: rgba(99,214,160,.22);
        }

        .status-active::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--success);
            box-shadow: 0 0 9px var(--success);
        }

        .status-next {
            color: var(--gold);
            background: rgba(232,189,98,.07);
            border-color: rgba(232,189,98,.17);
        }

        /* Pie */

        .footer {
            position: relative;
            z-index: 1;
            padding: 24px 15px;
            background: rgba(16,19,28,.75);
            border-top: 1px solid var(--border);
            color: var(--muted);
            font-size: 11px;
            text-align: center;
        }

        .footer strong {
            color: var(--gold);
            font-weight: 700;
        }

        /* Animaciones */

        @keyframes fade-up {
            from {
                opacity: 0;
                transform: translateY(17px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 900px) {
            .grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 650px) {
            .container {
                width: calc(100% - 26px);
                padding-top: 27px;
            }

            .welcome {
                padding: 27px 22px;
            }

            .welcome::after {
                right: -35px;
                font-size: 170px;
            }

            .stats {
                grid-template-columns: 1fr;
                gap: 10px;
                margin-bottom: 30px;
            }

            .stat {
                padding: 15px 18px;
            }

            .stat-value {
                font-size: 25px;
            }

            .grid {
                grid-template-columns: 1fr;
                gap: 13px;
            }

            .card {
                min-height: 225px;
            }

            .section-heading {
                align-items: flex-start;
                flex-direction: column;
                gap: 4px;
            }
        }

        @media (max-width: 480px) {
            .topbar {
                padding: 12px;
            }

            .brand {
                font-size: 15px;
            }

            .brand-mark {
                width: 39px;
                height: 39px;
                font-size: 21px;
            }

            .topbar-note {
                display: none;
            }

            .welcome h1 {
                font-size: 29px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
            }

            .cursor-light {
                display: none;
            }
        }
    </style>
</head>

<body>

    <div class="cursor-light" id="cursorLight"></div>

    <header class="topbar">
        <div class="topbar-inner">

            <a class="brand" href="{{ route('dashboard') }}">
                <span class="brand-mark">文</span>
                <span>Mandarin HSK Studio</span>
            </a>

            <span class="topbar-note">
                Tu espacio de aprendizaje del chino
            </span>

        </div>
    </header>


    <main class="container">

        {{-- Bienvenida --}}

        <section class="welcome">

            <div class="eyebrow">
                Tu espacio de estudio
            </div>

            <h1>
                Aprende chino <span>paso a paso</span>
            </h1>

            <p class="intro">
                Estudia el vocabulario HSK 3.0, domina la escritura de
                caracteres, comprende las estructuras gramaticales y
                desarrolla tus habilidades en mandarín mediante
                actividades prácticas diseñadas para avanzar desde
                el nivel inicial.
            </p>

        </section>


        {{-- Estadísticas --}}

        <section class="stats">

            <div class="stat">
                <span class="stat-decoration">汉</span>

                <div class="stat-label">
                    Vocabulario HSK 1 disponible
                </div>

                <div class="stat-value">
                    {{ $vocabularyCount }}
                </div>
            </div>

            <div class="stat">
                <span class="stat-decoration">级</span>

                <div class="stat-label">
                    Niveles de vocabulario disponibles
                </div>

                <div class="stat-value">
                    HSK 1–3
                </div>
            </div>

            <div class="stat">
                <span class="stat-decoration">练</span>

                <div class="stat-label">
                    Modalidad de aprendizaje
                </div>

                <div class="stat-value" style="font-size:22px">
                    Práctica libre
                </div>
            </div>

        </section>


        {{-- Aprendizaje principal --}}

        <div class="section-heading">

            <h2>
                <span>01.</span> Aprendizaje
            </h2>

            <span class="section-caption">
                Explora los contenidos disponibles
            </span>

        </div>


        <section class="grid">

            {{-- Vocabulario --}}

            <a class="card" href="{{ route('vocabulary.index') }}">

                <div class="card-icon">汉</div>

                <span class="status status-active">
                    Disponible
                </span>

                <h3>Vocabulario HSK</h3>

                <p>
                    Consulta palabras chinas, pronunciación pinyin,
                    tonos, significados en español y ejemplos.
                    Explora el vocabulario de los niveles HSK 1, 2 y 3.
                </p>

                <span class="card-link">
                    Explorar vocabulario <span>→</span>
                </span>

            </a>


            {{-- Práctica de vocabulario --}}

            <a class="card" href="{{ route('exercises.index') }}">

                <div class="card-icon">练</div>

                <span class="status status-active">
                    Disponible
                </span>

                <h3>Prácticas de vocabulario</h3>

                <p>
                    Configura sesiones de ejercicios, selecciona
                    niveles, modalidades y cantidad de preguntas.
                    Recibe correcciones y consulta tus resultados.
                </p>

                <span class="card-link">
                    Configurar práctica <span>→</span>
                </span>

            </a>


            {{-- Escritura y trazos --}}

            <a class="card" href="{{ route('strokes.index') }}">

                <div class="card-icon">✍</div>

                <span class="status status-active">
                    Disponible
                </span>

                <h3>Escritura y trazos</h3>

                <p>
                    Aprende el orden y la dirección correcta de los
                    trazos chinos. Practica la escritura de caracteres
                    y familiarízate con su estructura.
                </p>

                <span class="card-link">
                    Practicar escritura <span>→</span>
                </span>

            </a>


            {{-- Lecciones de gramática --}}

            <a class="card" href="{{ route('grammar.index') }}">

                <div class="card-icon">文</div>

                <span class="status status-active">
                    Disponible
                </span>

                <h3>Lecciones de gramática</h3>

                <p>
                    Estudia las estructuras gramaticales del HSK 3.0.
                    Consulta explicaciones, construcciones, usos,
                    ejemplos y errores frecuentes.
                </p>

                <span class="card-link">
                    Estudiar gramática <span>→</span>
                </span>

            </a>


            {{-- Ejercicios de gramática --}}

            <a class="card" href="{{ route('grammar-exercises.index') }}">

                <div class="card-icon">語</div>

                <span class="status status-active">
                    Disponible
                </span>

                <h3>Ejercicios de gramática</h3>

                <p>
                    Pon a prueba lo aprendido mediante ejercicios
                    de construcción de oraciones, selección de
                    respuestas, traducción y otras modalidades.
                </p>

                <span class="card-link">
                    Practicar gramática <span>→</span>
                </span>

            </a>

        </section>


        {{-- Próximas funcionalidades --}}

        <div class="section-heading">

            <h2>
                <span>02.</span> Próximas funcionalidades
            </h2>

            <span class="section-caption">
                Contenidos previstos para futuras fases
            </span>

        </div>


        <section class="grid">

            {{-- Comprensión auditiva --}}

            <article class="card">

                <div class="card-icon">听</div>

                <span class="status status-next">
                    Próxima fase
                </span>

                <h3>Escucha y dictado</h3>

                <p>
                    Entrena la comprensión auditiva, reconoce
                    palabras por su pronunciación y practica
                    el dictado en mandarín.
                </p>

                <span class="card-link">
                    En desarrollo
                </span>

            </article>


            {{-- Lectura --}}

            <article class="card">

                <div class="card-icon">阅读</div>

                <span class="status status-next">
                    Próxima fase
                </span>

                <h3>Lecturas y diálogos</h3>

                <p>
                    Lee textos graduados, explora conversaciones
                    cotidianas y responde preguntas para desarrollar
                    tu comprensión lectora.
                </p>

                <span class="card-link">
                    En desarrollo
                </span>

            </article>


            {{-- Progreso --}}

            <article class="card">

                <div class="card-icon">📊</div>

                <span class="status status-next">
                    Próxima fase
                </span>

                <h3>Progreso y estadísticas</h3>

                <p>
                    Consulta tus aciertos, errores, sesiones de estudio
                    y contenidos que necesitan más repaso.
                </p>

                <span class="card-link">
                    En desarrollo
                </span>

            </article>


            {{-- Simulacros --}}

            <article class="card">

                <div class="card-icon">考</div>

                <span class="status status-next">
                    Próxima fase
                </span>

                <h3>Simulacros HSK</h3>

                <p>
                    Evalúa tus conocimientos mediante pruebas
                    estructuradas, límites de tiempo y resultados
                    organizados por competencias.
                </p>

                <span class="card-link">
                    En desarrollo
                </span>

            </article>

        </section>

    </main>


    <footer class="footer">
        <strong>Mandarin HSK Studio</strong>
        · HSK 3.0 · Niveles 1–3
    </footer>


    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const cursorLight = document.getElementById('cursorLight');
            const cards = document.querySelectorAll('.card');

            // Iluminación ambiental que sigue al ratón.
            if (cursorLight && window.matchMedia('(pointer: fine)').matches) {

                let mouseX = window.innerWidth / 2;
                let mouseY = window.innerHeight / 2;

                let currentX = mouseX;
                let currentY = mouseY;

                document.addEventListener('mousemove', function (event) {
                    mouseX = event.clientX;
                    mouseY = event.clientY;
                });

                function animateLight() {

                    currentX += (mouseX - currentX) * 0.12;
                    currentY += (mouseY - currentY) * 0.12;

                    cursorLight.style.transform =
                        `translate(${currentX - 250}px, ${currentY - 250}px)`;

                    requestAnimationFrame(animateLight);
                }

                animateLight();
            }

            // Reflejo dinámico dentro de cada tarjeta.
            cards.forEach(function (card) {

                card.addEventListener('mousemove', function (event) {

                    const rect = card.getBoundingClientRect();

                    const x = event.clientX - rect.left;
                    const y = event.clientY - rect.top;

                    card.style.setProperty('--mouse-x', `${x}px`);
                    card.style.setProperty('--mouse-y', `${y}px`);
                });

            });

        });
    </script>

</body>
</html>
