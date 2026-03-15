<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Survey API</title>
    <style>
        :root {
            --bg: #efe4d4;
            --paper: #fffaf2;
            --panel: rgba(255, 249, 239, 0.94);
            --line: #231913;
            --accent: #cf4b0a;
            --accent-dark: #8f2f05;
            --gold: #e8b24c;
            --muted: #6e615a;
            --ok: #2f7d4d;
            --bad: #a62323;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Georgia, "Times New Roman", serif;
            color: var(--line);
            background:
                radial-gradient(circle at top left, rgba(232, 178, 76, 0.5), transparent 26%),
                radial-gradient(circle at bottom right, rgba(207, 75, 10, 0.16), transparent 30%),
                linear-gradient(135deg, #f8f0e5 0%, var(--bg) 100%);
        }

        .page {
            max-width: 1240px;
            margin: 0 auto;
            padding: 32px 18px 48px;
        }

        .hero {
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 22px;
            margin-bottom: 22px;
        }

        .panel {
            background: var(--panel);
            border: 2px solid rgba(35, 25, 19, 0.88);
            border-radius: 28px;
            box-shadow: 0 16px 38px rgba(62, 34, 17, 0.12);
        }

        .intro {
            padding: 32px;
        }

        .eyebrow {
            display: inline-block;
            margin-bottom: 18px;
            padding: 8px 14px;
            border: 1px solid rgba(35, 25, 19, 0.32);
            border-radius: 999px;
            font-size: 14px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            background: rgba(255, 255, 255, 0.72);
        }

        h1 {
            margin: 0 0 14px;
            font-size: clamp(42px, 7vw, 76px);
            line-height: 0.94;
            color: var(--accent);
        }

        .lead {
            margin: 0 0 22px;
            max-width: 760px;
            font-size: 21px;
            line-height: 1.55;
        }

        .chips,
        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .chips {
            margin-bottom: 26px;
        }

        .chip {
            padding: 10px 14px;
            border-radius: 999px;
            border: 1px solid rgba(35, 25, 19, 0.16);
            background: white;
            font-size: 15px;
        }

        .button,
        button {
            border: 2px solid var(--line);
            border-radius: 16px;
            background: white;
            color: var(--line);
            font: inherit;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: transform 0.18s ease, background 0.18s ease;
        }

        .button:hover,
        button:hover {
            transform: translateY(-1px);
        }

        .button,
        .toolbar button,
        .login-form button {
            padding: 13px 18px;
        }

        .button.primary,
        .login-form button.primary,
        .toolbar button.primary {
            background: var(--accent);
            border-color: var(--accent);
            color: #fff7ef;
        }

        .status {
            padding: 26px;
            display: grid;
            gap: 14px;
        }

        .status-card {
            padding: 18px;
            border-radius: 20px;
            border: 1px solid rgba(35, 25, 19, 0.14);
            background: rgba(255, 255, 255, 0.76);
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
            box-shadow: 0 0 0 6px rgba(47, 125, 77, 0.12);
        }

        .muted {
            color: var(--muted);
        }

        .workspace {
            display: grid;
            grid-template-columns: 360px 1fr;
            gap: 22px;
            align-items: start;
        }

        .section {
            padding: 24px;
        }

        .section h2 {
            margin: 0 0 14px;
            font-size: 30px;
        }

        .section p {
            line-height: 1.65;
        }

        .login-form {
            display: grid;
            gap: 12px;
        }

        label {
            display: grid;
            gap: 6px;
            font-size: 15px;
            color: var(--muted);
        }

        input,
        textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid rgba(35, 25, 19, 0.22);
            border-radius: 14px;
            background: #fff;
            color: var(--line);
            font: inherit;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin: 16px 0 14px;
        }

        .info-box {
            padding: 14px 16px;
            border-radius: 16px;
            border: 1px solid rgba(35, 25, 19, 0.14);
            background: rgba(255, 255, 255, 0.74);
            line-height: 1.6;
        }

        .info-box.ok {
            border-color: rgba(47, 125, 77, 0.35);
            background: rgba(47, 125, 77, 0.08);
        }

        .info-box.bad {
            border-color: rgba(166, 35, 35, 0.35);
            background: rgba(166, 35, 35, 0.08);
        }

        .surveys {
            display: grid;
            gap: 14px;
            margin-top: 14px;
        }

        .survey-card {
            padding: 18px;
            border-radius: 20px;
            border: 1px solid rgba(35, 25, 19, 0.14);
            background: rgba(255, 255, 255, 0.82);
        }

        .survey-title {
            margin: 0 0 8px;
            font-size: 24px;
        }

        .survey-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 8px;
        }

        .survey-meta span {
            padding: 6px 10px;
            border-radius: 999px;
            background: rgba(35, 25, 19, 0.08);
            font-size: 14px;
        }

        pre {
            margin: 14px 0 0;
            padding: 16px;
            overflow: auto;
            border-radius: 18px;
            background: #1d1714;
            color: #f9ecdc;
            font-size: 13px;
            line-height: 1.5;
        }

        code {
            padding: 2px 6px;
            border-radius: 8px;
            background: rgba(35, 25, 19, 0.08);
        }

        .mini-list {
            margin: 0;
            padding-left: 20px;
            line-height: 1.8;
        }

        @media (max-width: 980px) {
            .hero,
            .workspace {
                grid-template-columns: 1fr;
            }

            .page {
                padding-top: 20px;
            }

            h1 {
                font-size: 46px;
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
                <div class="eyebrow">Survey API • Laravel backend</div>
                <h1>Сервис опросов и голосований</h1>
                <p class="lead">
                    Теперь главная страница не просто объясняет, что это backend, а даёт базовую рабочую панель:
                    можно войти, получить JWT, запросить профиль и загрузить список опросов прямо из браузера.
                </p>

                <div class="chips">
                    <div class="chip">JWT-аутентификация</div>
                    <div class="chip">Защищённые API-запросы</div>
                    <div class="chip">Опросы и аналитика</div>
                </div>

                <div class="actions">
                    <a class="button primary" href="/api/surveys">API-эндпоинт</a>
                    <a class="button" href="/up">Проверка здоровья</a>
                </div>
            </article>

            <aside class="panel status">
                <div class="status-card">
                    <div class="status-line">
                        <span class="dot"></span>
                        <span>Сервис работает</span>
                    </div>
                    <div class="muted">Корневой маршрут и API доступны на <code>127.0.0.1:8000</code>.</div>
                </div>

                <div class="status-card">
                    <div class="status-line">Тестовые данные</div>
                    <div class="muted">Email: <code>author@example.com</code></div>
                    <div class="muted">Пароль: <code>password</code></div>
                </div>

                <div class="status-card">
                    <div class="status-line">Основные точки входа</div>
                    <ul class="mini-list">
                        <li><code>POST /api/auth/login</code></li>
                        <li><code>GET /api/auth/me</code></li>
                        <li><code>GET /api/surveys</code></li>
                    </ul>
                </div>
            </aside>
        </section>

        <section class="workspace">
            <aside class="panel section">
                <h2>Быстрый вход</h2>
                <p class="muted">Войди в систему, токен будет сохранён только в браузере через <code>localStorage</code>.</p>

                <form id="login-form" class="login-form">
                    <label>
                        Email
                        <input id="email" type="email" value="author@example.com" autocomplete="username">
                    </label>

                    <label>
                        Пароль
                        <input id="password" type="password" value="password" autocomplete="current-password">
                    </label>

                    <button class="primary" type="submit">Войти и получить JWT</button>
                </form>

                <div class="toolbar">
                    <button id="me-button" type="button">Профиль</button>
                    <button id="surveys-button" type="button">Список опросов</button>
                    <button id="logout-button" type="button">Сбросить токен</button>
                </div>

                <div id="auth-status" class="info-box">Токен ещё не получен.</div>
            </aside>

            <main class="panel section">
                <h2>Ответ API</h2>
                <p class="muted">После логина можно вызвать защищённые эндпоинты без Postman. Ниже выводится сырой JSON-ответ backend.</p>

                <div id="result-summary" class="info-box">Ожидание запроса.</div>
                <div id="surveys-list" class="surveys"></div>
                <pre id="result-json">{
  "message": "Ожидание данных"
}</pre>
            </main>
        </section>
    </div>

    <script>
        const storageKey = 'survey_api_token';
        const loginForm = document.getElementById('login-form');
        const authStatus = document.getElementById('auth-status');
        const resultSummary = document.getElementById('result-summary');
        const resultJson = document.getElementById('result-json');
        const surveysList = document.getElementById('surveys-list');
        const meButton = document.getElementById('me-button');
        const surveysButton = document.getElementById('surveys-button');
        const logoutButton = document.getElementById('logout-button');

        function getToken() {
            return localStorage.getItem(storageKey);
        }

        function setToken(token) {
            localStorage.setItem(storageKey, token);
        }

        function clearToken() {
            localStorage.removeItem(storageKey);
        }

        function setAuthBox(message, type = '') {
            authStatus.className = 'info-box' + (type ? ' ' + type : '');
            authStatus.textContent = message;
        }

        function setResultBox(message, type = '') {
            resultSummary.className = 'info-box' + (type ? ' ' + type : '');
            resultSummary.textContent = message;
        }

        function renderJson(data) {
            resultJson.textContent = JSON.stringify(data, null, 2);
        }

        function renderSurveys(data) {
            surveysList.innerHTML = '';

            const surveys = Array.isArray(data?.data) ? data.data : [];

            if (surveys.length === 0) {
                return;
            }

            surveys.forEach((survey) => {
                const card = document.createElement('article');
                card.className = 'survey-card';

                const title = document.createElement('h3');
                title.className = 'survey-title';
                title.textContent = survey.title;

                const meta = document.createElement('div');
                meta.className = 'survey-meta';
                meta.innerHTML = `
                    <span>Статус: ${survey.status}</span>
                    <span>Ответов: ${survey.responses_count ?? 0}</span>
                    <span>ID: ${survey.id}</span>
                `;

                const description = document.createElement('div');
                description.className = 'muted';
                description.textContent = survey.description || 'Описание не заполнено.';

                card.appendChild(title);
                card.appendChild(meta);
                card.appendChild(description);
                surveysList.appendChild(card);
            });
        }

        async function apiRequest(path, options = {}) {
            const headers = {
                'Accept': 'application/json',
                ...(options.body ? { 'Content-Type': 'application/json' } : {}),
                ...(options.headers || {}),
            };

            const token = getToken();

            if (token) {
                headers.Authorization = 'Bearer ' + token;
            }

            const response = await fetch(path, {
                ...options,
                headers,
            });

            const data = await response.json().catch(() => ({}));

            renderJson(data);
            return { response, data };
        }

        loginForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            surveysList.innerHTML = '';

            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;

            setResultBox('Выполняется логин...');

            const { response, data } = await apiRequest('/api/auth/login', {
                method: 'POST',
                body: JSON.stringify({ email, password }),
            });

            if (!response.ok) {
                setAuthBox('Логин не выполнен.', 'bad');
                setResultBox('Сервер вернул ошибку логина.', 'bad');
                return;
            }

            const token = data?.data?.token;

            if (!token) {
                setAuthBox('Токен в ответе не найден.', 'bad');
                setResultBox('Ответ логина неполный.', 'bad');
                return;
            }

            setToken(token);
            setAuthBox('JWT получен и сохранён в браузере.', 'ok');
            setResultBox('Логин выполнен успешно.', 'ok');
        });

        meButton.addEventListener('click', async () => {
            surveysList.innerHTML = '';
            setResultBox('Запрашивается профиль...');

            const { response } = await apiRequest('/api/auth/me');

            if (!response.ok) {
                setResultBox('Профиль не получен. Скорее всего, нужен JWT.', 'bad');
                return;
            }

            setResultBox('Профиль пользователя получен.', 'ok');
        });

        surveysButton.addEventListener('click', async () => {
            setResultBox('Загружается список опросов...');

            const { response, data } = await apiRequest('/api/surveys');

            if (!response.ok) {
                surveysList.innerHTML = '';
                setResultBox('Список опросов не получен. Нужен валидный JWT.', 'bad');
                return;
            }

            renderSurveys(data);
            setResultBox('Список опросов загружен.', 'ok');
        });

        logoutButton.addEventListener('click', () => {
            clearToken();
            surveysList.innerHTML = '';
            renderJson({ message: 'JWT удалён из localStorage' });
            setAuthBox('Токен удалён.', 'bad');
            setResultBox('Локальная сессия очищена.');
        });

        if (getToken()) {
            setAuthBox('JWT уже найден в localStorage.', 'ok');
        }
    </script>
</body>
</html>
