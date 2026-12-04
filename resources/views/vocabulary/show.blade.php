
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $word->hanzi }} — Mandarin HSK Studio</title>

    <style>
        :root {
            --bg: #f4f6fa;
            --surface: #fff;
            --text: #182230;
            --muted: #667085;
            --border: #e4e7ec;
            --primary: #3157a4;
            --accent: #b9343c;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: "Segoe UI", Arial, sans-serif;
            line-height: 1.65;
        }

        a { text-decoration: none; color: inherit; }

        .topbar {
            padding: 17px 24px;
            background: #17243b;
            color: white;
        }

        .topbar-inner {
            max-width: 1000px;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            font-weight: 750;
        }

        .brand-mark {
            display: grid;
            place-items: center;
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: var(--accent);
            font-size: 23px;
        }

        .container {
            width: min(900px, calc(100% - 32px));
            margin: auto;
            padding: 32px 0 55px;
        }

        .breadcrumb {
            margin-bottom: 22px;
            color: var(--muted);
            font-size: 13px;
        }

        .breadcrumb a { color: var(--primary); }

        .word-card {
            overflow: hidden;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
        }

        .word-hero {
            display: flex;
            align-items: center;
            gap: 30px;
            padding: 32px;
            border-bottom: 1px solid var(--border);
        }

        .hanzi {
            flex-shrink: 0;
            display: grid;
            place-items: center;
            width: 150px;
            min-height: 150px;
            padding: 12px;
            border: 1px solid #f0d9da;
            border-radius: 18px;
            background: #fff7f7;
            color: var(--accent);
            font-family: "Microsoft YaHei", "Noto Sans CJK SC",
                         "PingFang SC", sans-serif;
            font-size: 62px;
            line-height: 1.3;
            overflow-wrap: anywhere;
        }

        .eyebrow {
            color: var(--primary);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        h1 {
            margin: 6px 0;
            font-size: clamp(28px, 5vw, 38px);
            line-height: 1.25;
            overflow-wrap: anywhere;
        }

        .pinyin {
            color: var(--primary);
            font-size: 22px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .meaning {
            margin-top: 8px;
            font-size: 17px;
            font-weight: 650;
            overflow-wrap: anywhere;
        }

        .section {
            padding: 25px 32px;
            border-bottom: 1px solid var(--border);
        }

        .section:last-child { border-bottom: 0; }

        .section h2 {
            margin: 0 0 13px;
            font-size: 17px;
        }

        .example-chinese {
            font-family: "Microsoft YaHei", "Noto Sans CJK SC",
                         "PingFang SC", sans-serif;
            font-size: 23px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .example-pinyin {
            margin-top: 6px;
            color: var(--primary);
            overflow-wrap: anywhere;
        }

        .example-spanish {
            margin-top: 8px;
            color: var(--muted);
        }

        .metadata {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
        }

        .metadata-item {
            padding: 14px;
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow-wrap: anywhere;
        }

        .metadata-label {
            display: block;
            margin-bottom: 4px;
            color: var(--muted);
            font-size: 12px;
        }

        .back-link {
            display: inline-flex;
            margin-top: 22px;
            padding: 11px 16px;
            border-radius: 10px;
            background: var(--primary);
            color: white;
            font-weight: 700;
        }

        .footer {
            padding: 22px;
            border-top: 1px solid var(--border);
            background: white;
            color: var(--muted);
            text-align: center;
            font-size: 12px;
        }

        @media (max-width: 600px) {
            .word-hero {
                align-items: flex-start;
                flex-direction: column;
                padding: 22px;
                gap: 20px;
            }

            .hanzi {
                width: 120px;
                min-height: 120px;
                font-size: 50px;
            }

            .section { padding: 22px; }

            .metadata { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body>
    <header class="topbar">
        <div class="topbar-inner">
            <a class="brand" href="{{ route('dashboard') }}">
                <span class="brand-mark">文</span>
                <span>Mandarin HSK Studio</span>
            </a>

            <a href="{{ route('vocabulary.index') }}">Vocabulario</a>
        </div>
    </header>

    <main class="container">
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">Inicio</a>
            /
            <a href="{{ route('vocabulary.index') }}">Vocabulario HSK 1</a>
            /
            {{ $word->hanzi }}
        </div>

        <article class="word-card">
            <section class="word-hero">
                <div class="hanzi" lang="zh">{{ $word->hanzi }}</div>

                <div>
                    <div class="eyebrow">
                        HSK 3.0 · Nivel 1 · Palabra {{ $word->syllabus_number }}
                    </div>

                    <h1 lang="zh">{{ $word->hanzi }}</h1>

                    <div class="pinyin" lang="zh-Latn">
                        {{ $word->pinyin }}
                    </div>

                    <div class="meaning">
                        {{ $word->meaning_es }}
                    </div>
                </div>
            </section>

            @if ($word->example_chinese)
                <section class="section">
                    <h2>Ejemplo de uso</h2>

                    <div class="example-chinese" lang="zh">
                        {{ $word->example_chinese }}
                    </div>

                    @if ($word->example_pinyin)
                        <div class="example-pinyin" lang="zh-Latn">
                            {{ $word->example_pinyin }}
                        </div>
                    @endif

                    @if ($word->example_spanish)
                        <div class="example-spanish">
                            {{ $word->example_spanish }}
                        </div>
                    @endif
                </section>
            @endif

            <section class="section">
                <h2>Información de la palabra</h2>

                <div class="metadata">
                    <div class="metadata-item">
                        <span class="metadata-label">Nivel del programa</span>
                        HSK {{ $word->source_level }}
                    </div>

                    <div class="metadata-item">
                        <span class="metadata-label">Tonos registrados</span>
                        {{ $word->tones ?: 'No especificados' }}
                    </div>

                    <div class="metadata-item">
                        <span class="metadata-label">Categoría gramatical</span>
                        {{ $word->part_of_speech ?: 'Pendiente de completar' }}
                    </div>

                    <div class="metadata-item">
                        <span class="metadata-label">Estado de revisión</span>
                        {{ $word->validation_status === 'pending'
                            ? 'Pendiente de revisión editorial'
                            : $word->validation_status }}
                    </div>
                </div>
            </section>
        </article>

        <a href="{{ route('vocabulary.index') }}" class="back-link">
            ← Volver al vocabulario
        </a>
    </main>

    <footer class="footer">
        Mandarin HSK Studio · Material de estudio HSK 3.0 · Nivel 1
    </footer>
</body>
</html>
