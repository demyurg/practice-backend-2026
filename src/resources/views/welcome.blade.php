<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Survey API</title>
    <style>
        :root {
            --bg: #f4efe6;
            --paper: #fffaf2;
            --line: #1f1a17;
            --accent: #d94f04;
            --accent-soft: #f0b14a;
            --muted: #6d625c;
            --ok: #2e7d32;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Georgia, "Times New Roman", serif;
            background:
                radial-gradient(circle at top left, rgba(240, 177, 74, 0.45), transparent 28%),
                radial-gradient(circle at bottom right, rgba(217, 79, 4, 0.18), transparent 32%),
                linear-gradient(135deg, #f8f2e9 0%, var(--bg) 100%);
            color: var(--line);
        }

        .page {
            max-width: 1120px;
            margin: 0 auto;
            padding: 48px 20px 64px;
        }

        .hero {
            display: grid;
            grid-template-columns: 1.25fr 0.9fr;
            gap: 24px;
            align-items: stretch;
        }

        .panel {
            background: rgba(255, 250, 242, 0.92);
            border: 2px solid rgba(31, 26, 23, 0.85);
            border-radius: 28px;
            box-shadow: 0 18px 40px rgba(69, 41, 17, 0.12);
        }

        .intro {
            padding: 34px 34px 28px;
        }

        .eyebrow {
            display: inline-block;
            margin-bottom: 18px;
            padding: 8px 14px;
            border: 1px solid rgba(31, 26, 23, 0.5);
            border-radius: 999px;
            font-size: 14px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            background: rgba(255, 255, 255, 0.6);
        }

        h1 {
            margin: 0 0 16px;
            font-size: clamp(42px, 7vw, 78px);
            line-height: 0.94;
            color: var(--accent);
        }

        .lead {
            margin: 0 0 24px;
            max-width: 760px;
            font-size: 20px;
            line-height: 1.55;
        }

        .meta {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 28px;
        }

        .chip {
            padding: 10px 14px;
            border-radius: 999px;
            border: 1px solid rgba(31, 26, 23, 0.2);
            background: #fff;
            font-size: 15px;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 160px;
            padding: 14px 18px;
            border-radius: 16px;
            border: 2px solid var(--line);
            text-decoration: none;
            color: var(--line);
            font-weight: 700;
            background: #fff;
        }

        .button.primary {
            background: var(--accent);
            color: #fff7ef;
            border-color: var(--accent);
        }

        .status {
            padding: 28px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background:
                linear-gradient(180deg, rgba(255, 255, 255, 0.92) 0%, rgba(253, 239, 220, 0.92) 100%);
        }

        .status h2,
        .section h2 {
            margin: 0 0 14px;
            font-size: 26px;
        }

        .status-card {
            padding: 18px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.78);
            border: 1px solid rgba(31, 26, 23, 0.14);
            margin-bottom: 14px;
        }

        .status-line {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
            font-size: 18px;
            font-weight: 700;
        }

        .dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: var(--ok);
            box-shadow: 0 0 0 6px rgba(46, 125, 50, 0.12);
        }

        .muted {
            color: var(--muted);
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-top: 24px;
        }

        .section {
            padding: 24px;
        }

        .section ul {
            margin: 0;
            padding-left: 20px;
            line-height: 1.8;
        }

        code {
            padding: 2px 6px;
            border-radius: 8px;
            background: rgba(31, 26, 23, 0.08);
            font-size: 0.95em;
        }

        .footer {
            margin-top: 24px;
            padding: 18px 4px 0;
            font-size: 15px;
            color: var(--muted);
        }

        @media (max-width: 900px) {
            .hero,
            .grid {
                grid-template-columns: 1fr;
            }

            .page {
                padding-top: 24px;
            }

            h1 {
                font-size: 44px;
            }

            .lead {
                font-size: 18px;
            }
        }
    </style>
</head>
<body>
    <div class="page">
        <section class="hero">
            <article class="panel intro">
                <div class="eyebrow">Survey API • Laravel + PostgreSQL</div>
                <h1>Сервис опросов и голосований</h1>
                <p class="lead">
                    Это backend-проект. Главная страница показывает состояние API, а рабочие сценарии доступны
                    через REST-эндпоинты в пространстве <code>/api</code>.
                </p>

                <div class="meta">
                    <div class="chip">JWT-аутентификация</div>
                    <div class="chip">Опросы, вопросы, варианты</div>
                    <div class="chip">Аналитика и экспорт JSON</div>
                </div>

                <div class="actions">
                    <a class="button primary" href="/api/surveys">Открыть API</a>
                    <a class="button" href="https://swagger.io/specification/" target="_blank" rel="noreferrer">OpenAPI 3.0</a>
                </div>
            </article>

            <aside class="panel status">
                <div>
                    <h2>Состояние сервиса</h2>
                    <div class="status-card">
                        <div class="status-line">
                            <span class="dot"></span>
                            <span>API запущен</span>
                        </div>
                        <div class="muted">Корневой маршрут работает. Проверка здоровья доступна по <code>/up</code>.</div>
                    </div>
                    <div class="status-card">
                        <div class="status-line">Основной префикс</div>
                        <div><code>/api</code></div>
                    </div>
                    <div class="status-card">
                        <div class="status-line">Локальный адрес</div>
                        <div><code>http://127.0.0.1:8000</code></div>
                    </div>
                </div>
            </aside>
        </section>

        <section class="grid">
            <article class="panel section">
                <h2>Auth</h2>
                <ul>
                    <li><code>POST /api/auth/register</code></li>
                    <li><code>POST /api/auth/login</code></li>
                    <li><code>GET /api/auth/me</code></li>
                </ul>
            </article>

            <article class="panel section">
                <h2>Опросы</h2>
                <ul>
                    <li><code>GET /api/surveys</code></li>
                    <li><code>POST /api/surveys</code></li>
                    <li><code>PUT /api/surveys/{id}</code></li>
                    <li><code>POST /api/surveys/{id}/publish</code></li>
                    <li><code>POST /api/surveys/{id}/close</code></li>
                </ul>
            </article>

            <article class="panel section">
                <h2>Прохождение и результаты</h2>
                <ul>
                    <li><code>GET /api/surveys/{id}/take</code></li>
                    <li><code>POST /api/surveys/{id}/responses</code></li>
                    <li><code>GET /api/surveys/{id}/results</code></li>
                    <li><code>GET /api/surveys/{id}/results/export</code></li>
                </ul>
            </article>
        </section>

        <div class="footer">
            Для ручной проверки используй Postman, Insomnia, curl или Swagger UI на основе файла <code>docs/openapi.yaml</code>.
        </div>
    </div>
</body>
</html>
