
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Vocabulario HSK 1 | Mandarin HSK Studio</title>

    <style>
        :root {
            --background: #f4f6fa;
            --surface: #ffffff;
            --surface-soft: #f8fafc;
            --text: #182230;
            --muted: #667085;
            --border: #e4e7ec;
            --primary: #3157a4;
            --primary-dark: #24427e;
            --accent: #c83d43;
            --success: #16794b;
            --radius: 16px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--background);
            color: var(--text);
            font-family: "Segoe UI", Arial, sans-serif;
            line-height: 1.6;
        }

        button,
        input {
            font: inherit;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .topbar {
            background: #17243b;
            color: #fff;
            padding: 18px 24px;
        }

        .topbar-inner {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 700;
            font-size: 18px;
        }

        .brand-mark {
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            background: var(--accent);
            border-radius: 12px;
            font-size: 23px;
        }

        .topbar-label {
            color: #c8d2e3;
            font-size: 13px;
        }

        .container {
            width: min(1200px, calc(100% - 36px));
            margin: 0 auto;
            padding: 34px 0 50px;
        }

        .breadcrumb {
            margin-bottom: 18px;
            color: var(--muted);
            font-size: 13px;
        }

        .breadcrumb span {
            margin: 0 7px;
        }

        .hero {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 24px;
            margin-bottom: 28px;
        }

        .eyebrow {
            color: var(--primary);
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.3px;
        }

        .dashboard-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 10px 15px;
    border: 1px solid #d5ad58;
    border-radius: 10px;
    color: inherit;
    text-decoration: none;
    font-weight: 700;
    transition: .2s ease;
}

.dashboard-link:hover {
    border-color: #e8bd62;
    filter: brightness(1.15);
}

        h1 {
            margin: 6px 0 8px;
            font-size: clamp(28px, 4vw, 38px);
            line-height: 1.2;
            letter-spacing: -1px;
        }

        .hero-description {
            max-width: 650px;
            margin: 0;
            color: var(--muted);
            font-size: 15px;
        }

        .level-badge {
            flex-shrink: 0;
            padding: 10px 15px;
            border: 1px solid #d7e1f5;
            border-radius: 12px;
            background: #edf3ff;
            color: var(--primary-dark);
            font-weight: 700;
            font-size: 13px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 26px;
        }

        .stat-card {
            padding: 19px 21px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
        }

        .stat-label {
            color: var(--muted);
            font-size: 13px;
        }

        .stat-value {
            margin-top: 4px;
            font-size: 25px;
            font-weight: 750;
            line-height: 1.4;
        }

        .search-panel {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
            margin-bottom: 18px;
            padding: 18px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
        }

        .search-form {
            display: flex;
            flex: 1;
            gap: 10px;
            min-width: min(100%, 300px);
        }

        .search-input {
            width: 100%;
            min-width: 0;
            padding: 12px 15px;
            border: 1px solid #d0d5dd;
            border-radius: 10px;
            outline: none;
            background: #fff;
            color: var(--text);
        }

        .search-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px #3157a41c;
        }

        .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 11px 17px;
            border: 0;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 650;
            white-space: nowrap;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
        }

        .btn-secondary {
            border: 1px solid var(--border);
            background: white;
            color: var(--text);
        }

        .results-label {
            color: var(--muted);
            font-size: 13px;
        }

        .results-label strong {
            color: var(--text);
        }

        .vocabulary-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 17px;
        }

        .word-card {
            min-width: 0;
            padding: 21px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            transition: border-color .2s, transform .2s;
        }

        .word-card:hover {
            border-color: #b8c8e9;
            transform: translateY(-2px);
        }

        .word-header {
            display: flex;
            align-items: flex-start;
            gap: 17px;
        }

        .hanzi {
            flex-shrink: 0;
            min-width: 94px;
            min-height: 94px;
            display: grid;
            place-items: center;
            padding: 8px;
            border: 1px solid #f0d9da;
            border-radius: 14px;
            background: #fff7f7;
            color: #a92e37;
            font-family: "Microsoft YaHei", "Noto Sans CJK SC",
                         "PingFang SC", sans-serif;
            font-size: 42px;
            line-height: 1.25;
            overflow-wrap: anywhere;
        }

        .word-information {
            flex: 1;
            min-width: 0;
        }

        .word-number {
            color: var(--muted);
            font-size: 11px;
            font-weight: 750;
            letter-spacing: .7px;
            text-transform: uppercase;
        }

        .pinyin {
            margin-top: 3px;
            color: var(--primary);
            font-size: 19px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .meaning {
            margin-top: 5px;
            font-size: 15px;
            font-weight: 650;
            overflow-wrap: anywhere;
        }

        .example-section {
            margin-top: 19px;
            padding-top: 16px;
            border-top: 1px solid var(--border);
        }

        .example-label {
            margin-bottom: 7px;
            color: var(--muted);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .8px;
            text-transform: uppercase;
        }

        .example-chinese {
            font-family: "Microsoft YaHei", "Noto Sans CJK SC",
                         "PingFang SC", sans-serif;
            font-size: 18px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .example-pinyin {
            margin-top: 3px;
            color: var(--primary);
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        .example-spanish {
            margin-top: 5px;
            color: var(--muted);
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        .empty-state {
            grid-column: 1 / -1;
            padding: 45px 20px;
            border: 1px dashed #cbd5e1;
            border-radius: var(--radius);
            background: var(--surface);
            text-align: center;
        }

        .empty-state h2 {
            margin-top: 0;
        }

        .pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            margin-top: 25px;
            padding: 17px 0;
        }

        .pagination-info {
            color: var(--muted);
            font-size: 13px;
        }

        .pagination-actions {
            display: flex;
            gap: 9px;
        }

        .btn-disabled {
            opacity: .45;
            cursor: not-allowed;
        }

        .footer {
            padding: 25px 18px;
            border-top: 1px solid var(--border);
            background: #fff;
            color: var(--muted);
            text-align: center;
            font-size: 12px;
        }

       @media (max-width: 700px) {
    .topbar-inner,
    .hero {
        align-items: flex-start;
        flex-direction: column;
    }

    .topbar-label {
        display: none;
    }

    .stats {
        grid-template-columns: 1fr;
        gap: 10px;
    }

    .stat-card {
        padding: 14px 17px;
    }

    .stat-value {
        font-size: 22px;
    }

    .search-form {
        flex-wrap: wrap;
    }

    .search-form .btn {
        flex: 1;
    }

    .pagination {
        align-items: flex-start;
        flex-direction: column;
    }

    .pagination-actions {
        width: 100%;
    }

    .pagination-actions .btn {
        flex: 1;
    }
}

        @media (max-width: 380px) {
            .container {
                width: calc(100% - 24px);
            }

            .word-card {
                padding: 14px;
            }

            .hanzi {
                min-width: 76px;
                min-height: 76px;
                font-size: 34px;
            }

            .word-header {
                gap: 12px;
            }
        }
        
        .level-select {
    width: auto;
    max-width: 100%;
    cursor: pointer;
}

.sr-only {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
    border: 0;
}

@media (max-width: 700px) {
    .level-select {
        width: 100%;
    }
}
.filter-select {
    width: auto;
    max-width: 100%;
    cursor: pointer;
}

@media (max-width: 700px) {
    .filter-select {
        width: 100%;
    }
}
    </style>
</head>

<body>
    <header class="topbar">
        <div class="topbar-inner">
            <a href="{{ route('vocabulary.index') }}" class="brand">
                <span class="brand-mark">文</span>
                <span>Mandarin HSK Studio</span>
            </a>

            <span class="topbar-label">
                Tu espacio de aprendizaje del chino mandarín
            </span>

            <a href="{{ route('dashboard') }}" class="dashboard-link">
    ← Volver al inicio
</a>
        </div>
    </header>

    <main class="container">
        <div class="breadcrumb">
            Inicio <span>/</span> Vocabulario <span>/</span> HSK {{ $level }}
        </div>

        <section class="hero">
            <div>
                <div class="eyebrow">Vocabulario oficial del programa HSK 3.0</div>
                <h1>Vocabulario HSK {{ $level }}</h1>
                <p class="hero-description">
                    Explora las palabras de nivel inicial, aprende su significado,
                    consulta su pronunciación en pinyin y estudia ejemplos de uso
                    en chino con traducción al español.
                </p>
            </div>

            <div class="level-badge">
                 Nivel {{ $level }} ·
                 {{ [1 => 'Principiante', 2 => 'Elemental', 3 => 'Preintermedio'][$level] }}
            </div>
        </section>

        <section class="stats">
            <div class="stat-card">
                <div class="stat-label">Palabras del nivel</div>
                <div class="stat-value">{{ $totalVocabulary }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Resultados encontrados</div>
                <div class="stat-value">{{ $vocabularies->total() }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Palabras por página</div>
                <div class="stat-value">{{ $vocabularies->perPage() }}</div>
            </div>
        </section>

        <section class="search-panel">
            <form
                action="{{ route('vocabulary.index') }}"
                method="GET"
                class="search-form"
            >

            <label for="level" class="sr-only">Nivel HSK</label>

<select
    id="level"
    name="level"
    class="search-input level-select"
    aria-label="Seleccionar nivel HSK"
    onchange="this.form.requestSubmit()"
>
    <option value="1" @selected($level === 1)>
        HSK 1 · 300 palabras
    </option>

    <option value="2" @selected($level === 2)>
        HSK 2 · 200 palabras
    </option>

    <option value="3" @selected($level === 3)>
        HSK 3 · 500 palabras
    </option>
</select>

<label for="search_by" class="sr-only">Buscar por</label>

<select
    id="search_by"
    name="search_by"
    class="search-input filter-select"
    aria-label="Filtrar búsqueda por"
    onchange="this.form.requestSubmit()"
>
    <option value="all" @selected($searchBy === 'all')>
        Todos los campos
    </option>

    <option value="meaning" @selected($searchBy === 'meaning')>
        Significado
    </option>

    <option value="pinyin" @selected($searchBy === 'pinyin')>
        Pinyin
    </option>

    <option value="hanzi" @selected($searchBy === 'hanzi')>
        Caracteres chinos
    </option>

    <option value="example" @selected($searchBy === 'example')>
        Ejemplos
    </option>
</select>

                <input
                    type="search"
                    name="q"
                    class="search-input"
                    value="{{ $search }}"
                    placeholder="Buscar por 汉字, pinyin o significado..."
                    aria-label="Buscar vocabulario"
                    maxlength="150"
                >

                <button type="submit" class="btn btn-primary">
                    Buscar
                </button>

                @if ($search !== '')
                    <a
                        href="{{ route('vocabulary.index') }}"
                        class="btn btn-secondary"
                    >
                        Limpiar
                    </a>
                @endif
            </form>

            <div class="results-label">
                Mostrando
                <strong>{{ $vocabularies->count() }}</strong>
                de
                <strong>{{ $vocabularies->total() }}</strong>
                resultados
            </div>
        </section>

        <section class="vocabulary-grid">
            @forelse ($vocabularies as $word)
                <article class="word-card">
                     <a
                href="{{ route('vocabulary.show', $word) }}"
                style="display:block; color:inherit; text-decoration:none;"
                aria-label="Ver ficha de {{ $word->hanzi }}"
                >
                    <div class="word-header">
                        <div class="hanzi" lang="zh">
                            {{ $word->hanzi }}
                        </div>

                        <div class="word-information">
                            <div class="word-number">
                                Palabra {{ $word->syllabus_number }}
                            </div>

                            <div class="pinyin" lang="zh-Latn">
                                {{ $word->pinyin }}
                            </div>

                            <div class="meaning">
                                {{ $word->meaning_es }}
                            </div>
                        </div>
                    </div>

                    @if ($word->example_chinese)
                        <div class="example-section">
                            <div class="example-label">Ejemplo de uso</div>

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
                        </div>
                    @endif
                    </a>
                </article>
            @empty
                <div class="empty-state">
                    <h2>No se encontraron palabras</h2>
                    <p>
                        Prueba con otro carácter chino, una expresión en pinyin
                        o un significado en español.
                    </p>

                    <a
                        href="{{ route('vocabulary.index') }}"
                        class="btn btn-primary"
                    >
                        Ver todo el vocabulario
                    </a>
                </div>
            @endforelse
        </section>

        @if ($vocabularies->hasPages())
            <nav class="pagination" aria-label="Paginación del vocabulario">
                <div class="pagination-info">
                    Página {{ $vocabularies->currentPage() }}
                    de {{ $vocabularies->lastPage() }}
                </div>

                <div class="pagination-actions">
                    @if ($vocabularies->onFirstPage())
                        <span class="btn btn-secondary btn-disabled">
                            ← Anterior
                        </span>
                    @else
                        <a
                            href="{{ $vocabularies->previousPageUrl() }}"
                            class="btn btn-secondary"
                        >
                            ← Anterior
                        </a>
                    @endif

                    @if ($vocabularies->hasMorePages())
                        <a
                            href="{{ $vocabularies->nextPageUrl() }}"
                            class="btn btn-primary"
                        >
                            Siguiente →
                        </a>
                    @else
                        <span class="btn btn-primary btn-disabled">
                            Siguiente →
                        </span>
                    @endif
                </div>
            </nav>
        @endif
    </main>

    <footer class="footer">
        <p>
            Mandarin HSK Studio · Material de estudio HSK 3.0 · Nivel {{ $level }}
        </p>
        <p>
            Fuente del vocabulario:
            <a
                href="https://gushichinese.com/es/hsk-3.0/downloads"
                target="_blank"
                rel="noopener noreferrer"
            >
                Gushi Chinese
            </a>
            · Licencia de los datos: CC BY-SA 4.0.
        </p>
    </footer>
</body>
</html>
