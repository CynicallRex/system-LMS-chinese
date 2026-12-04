<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados | Mandarin HSK</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 20px;
            background: #10131c;
            color: #f4f5f8;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        .card {
            width: min(540px, 100%);
            padding: 32px;
            background: #191e2b;
            border: 1px solid #ffffff12;
            border-radius: 22px;
            text-align: center;
        }

        .eyebrow {
            color: #e8bd62;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        h1 { margin: 12px 0; }

        .score {
            display: grid;
            place-items: center;
            width: 150px;
            height: 150px;
            margin: 28px auto;
            border: 7px solid #e8bd62;
            border-radius: 50%;
            color: #ffe5a1;
            font-size: 35px;
            font-weight: 800;
        }

        .score small {
            display: block;
            color: #aab2c3;
            font-size: 12px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin: 26px 0;
        }

        .stat {
            padding: 16px 8px;
            background: #222a3a;
            border-radius: 12px;
        }

        .stat strong {
            display: block;
            margin-bottom: 6px;
            font-size: 23px;
        }

        .stat span {
            color: #aab2c3;
            font-size: 12px;
        }

        .correct { color: #53d69b; }
        .incorrect { color: #ff7777; }

        .meta {
            color: #aab2c3;
            line-height: 1.7;
        }

        .button {
            display: block;
            margin-top: 12px;
            padding: 14px;
            border-radius: 11px;
            text-decoration: none;
            font-weight: 800;
        }

        .primary {
            color: #17140d;
            background: #e8bd62;
        }

        .secondary {
            color: #f4f5f8;
            background: #303748;
        }

        @media (max-width: 400px) {
            .card { padding: 22px 16px; }
            .stats { gap: 6px; }
            .stat span { font-size: 10px; }
        }
    </style>
</head>
<body>
    <main class="card">
        <p class="eyebrow">Práctica completada</p>
        <h1>¡Buen trabajo!</h1>
        <p class="meta">
            HSK {{ $results['level'] }} · {{ $results['type_label'] }}
        </p>

        <div class="score">
            <div>
                {{ $results['percentage'] }}%
                <small>de aciertos</small>
            </div>
        </div>

        <div class="stats">
            <div class="stat">
                <strong>{{ $results['total'] }}</strong>
                <span>Preguntas</span>
            </div>

            <div class="stat">
                <strong class="correct">{{ $results['correct'] }}</strong>
                <span>Correctas</span>
            </div>

            <div class="stat">
                <strong class="incorrect">{{ $results['incorrect'] }}</strong>
                <span>Incorrectas</span>
            </div>
        </div>

        <a href="{{ route('exercises.index') }}" class="button primary">
            Practicar otra vez
        </a>

        <a href="{{ route('dashboard') }}" class="button secondary">
            Volver al dashboard
        </a>
    </main>
</body>
</html>