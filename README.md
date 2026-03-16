# Survey API — сервис опросов и голосований

Проект по преддипломной практике: реализация REST API сервиса опросов и голосований на **Python + Flask** c использованием **PostgreSQL**.

Реализованы все 6 чекпоинтов из задания [`projects/survey-api.md`](./projects/survey-api.md): от проектирования и авторизации до аналитики, тестов, Swagger и Docker.

---

## Стек

- **Язык:** Python 3.11+
- **Фреймворк:** Flask
- **БД:** PostgreSQL
- **ORM:** SQLAlchemy (через Flask‑SQLAlchemy)
- **Миграции:** Flask‑Migrate (Alembic)
- **Аутентификация:** JWT (Flask‑JWT‑Extended)
- **Тесты:** pytest, pytest‑flask

---

## Структура репозитория

```
├── README.md
├── docs/
│   ├── er-diagram.png     # ER-диаграмма (экспорт из dbdiagram.io) или заглушка
│   └── openapi.yaml       # Swagger/OpenAPI спецификация
├── src/
│   ├── app/
│   │   ├── __init__.py
│   │   ├── config.py
│   │   ├── extensions.py
│   │   ├── models.py
│   │   ├── auth.py
│   │   ├── surveys.py
│   │   └── analytics.py
│   └── wsgi.py
├── tests/
│   ├── conftest.py
│   ├── test_auth.py
│   ├── test_surveys_crud.py
│   ├── test_lifecycle.py
│   └── test_responses_and_analytics.py
├── migrations/            # Миграции Alembic (Flask‑Migrate)
├── Dockerfile
├── docker-compose.yml
├── requirements.txt
└── .gitignore
```

---

## Модель данных (ER‑диаграмма)

ER‑диаграмма находится в `docs/er-diagram.png`. Кратко сущности:

- **User** — пользователь с ролями `author` и/или `respondent`
- **Survey** — опрос (заголовок, описание, статус: draft/published/closed, автор)
- **Question** — вопрос опроса (тип: single, multiple, text; порядок)
- **Choice** — вариант ответа для вопросов с выбором
- **Response** — попытка прохождения опроса конкретным пользователем
- **Answer** — ответ на конкретный вопрос внутри `Response`

---

## Основные эндпоинты

Все эндпоинты и схемы запросов/ответов подробно описаны в `docs/openapi.yaml`. Кратко:

- **Аутентификация**
  - `POST /auth/register` — регистрация
  - `POST /auth/login` — получение JWT
- **Опросы (автор)**
  - `POST /surveys` — создать опрос
  - `GET /surveys/my` — список моих опросов с фильтрацией/пагинацией
  - `PATCH /surveys/{id}` — редактировать (только в статусе draft)
  - `POST /surveys/{id}/publish` — опубликовать
  - `POST /surveys/{id}/close` — закрыть
  - `POST /surveys/{id}/questions` — добавить вопрос
  - `POST /questions/{id}/choices` — добавить варианты ответа
- **Прохождение опросов (респондент)**
  - `GET /surveys/active` — список опубликованных опросов
  - `GET /surveys/{id}` — получить опубликованный опрос для прохождения
  - `POST /surveys/{id}/responses` — отправить ответы
- **Аналитика (автор)**
  - `GET /surveys/{id}/stats` — статистика по опросу
  - `GET /surveys/{id}/export` — экспорт результатов в JSON

Подробные правила валидации и ошибок см. в Swagger‑документации.

---

## Запуск в Docker (рекомендуемый способ)

Требуется установленный Docker и Docker Compose.

```bash
docker-compose up --build
```

После успешного старта:

- API доступно по адресу `http://localhost:8000`
- Swagger UI (через ReDoc или swagger-ui) доступен по адресу `http://localhost:8000/docs`

Для остановки:

```bash
docker-compose down
```

---

## Локальный запуск без Docker

Создайте и активируйте виртуальное окружение, затем установите зависимости:

```bash
pip install -r requirements.txt
flask db upgrade         # применить миграции
flask run --app src.wsgi --debug
```

По умолчанию приложение ожидает переменные окружения (могут быть заданы через `.env` или в системе):

- `DATABASE_URL` — строка подключения к PostgreSQL (например, `postgresql+psycopg2://survey:survey@localhost:5432/survey_db`)
- `JWT_SECRET_KEY` — секретный ключ для JWT

---

## Тесты

Запуск автотестов:

```bash
pytest
```

Тесты покрывают:

- регистрацию и логин;
- CRUD опросов и ограничение редактирования опубликованных;
- прохождение опроса, валидацию ответов и запрет повторного прохождения;
- базовую аналитику по вопросам с выбором.

---

## Соответствие чекпоинтам

- **Чекпоинт 1** — спроектирована схема БД, список эндпоинтов, настроены миграции.
- **Чекпоинт 2** — реализована регистрация/авторизация (JWT), CRUD опросов и вопросов, сидеры.
- **Чекпоинт 3** — реализован жизненный цикл опроса и прохождение с валидацией и защитой от повторов.
- **Чекпоинт 4** — реализована аналитика, фильтрация и пагинация списка опросов.
- **Чекпоинт 5** — добавлены автотесты, Swagger/OpenAPI, Dockerfile и docker-compose.
- **Чекпоинт 6** — проект готов к финализации и защите.
