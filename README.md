# Survey API

REST API сервиса опросов и голосований на `PHP + Laravel + PostgreSQL + Docker`.

## Возможности

- JWT-аутентификация: регистрация, вход, профиль текущего пользователя.
- CRUD опросов с авторским доступом.
- CRUD вопросов и вариантов ответов.
- Жизненный цикл опроса: `draft -> published -> closed`.
- Прохождение опубликованных опросов с валидацией ответов по типам вопросов.
- Защита от повторного прохождения одним пользователем.
- Аналитика по результатам опроса.
- Экспорт результатов в JSON.
- Пагинация списка опросов.
- Фильтрация: `my`, `active`, `closed`.
- Сортировка: по дате создания и по количеству ответов.

## Предметная область

Основные сущности:

- `users`
- `surveys`
- `questions`
- `question_options`
- `survey_responses`
- `answers`

Типы вопросов:

- `single_choice`
- `multiple_choice`
- `text`

Статусы опроса:

- `draft`
- `published`
- `closed`

## Стек

- PHP 8.2
- Laravel 12
- PostgreSQL 16
- Docker / Docker Compose
- PHPUnit
- OpenAPI 3.0

## Структура репозитория

```text
.
|-- README.md
|-- docs/
|   |-- api-contract.md
|   |-- database-schema.md
|   |-- er-diagram.dbml
|   |-- er-diagram.png
|   |-- openapi.yaml
|   |-- project-audit.md
|   `-- roles-and-permissions.md
|-- docker/
|   `-- app-entrypoint.sh
|-- src/
|   |-- app/
|   |-- bootstrap/
|   |-- config/
|   |-- database/
|   |-- public/
|   |-- routes/
|   `-- tests/
|-- Dockerfile
`-- docker-compose.yml
```

## Документация

- ER-диаграмма: [docs/er-diagram.png](docs/er-diagram.png)
- Схема БД: [docs/database-schema.md](docs/database-schema.md)
- Роли и доступ: [docs/roles-and-permissions.md](docs/roles-and-permissions.md)
- API-контракт: [docs/api-contract.md](docs/api-contract.md)
- OpenAPI: [docs/openapi.yaml](docs/openapi.yaml)
- Аудит и план доработки: [docs/project-audit.md](docs/project-audit.md)

## Основные эндпоинты

### Auth

- `POST /api/auth/register`
- `POST /api/auth/login`
- `GET /api/auth/me`

### Surveys

- `GET /api/surveys`
- `POST /api/surveys`
- `GET /api/surveys/{id}`
- `PUT /api/surveys/{id}`
- `DELETE /api/surveys/{id}`
- `POST /api/surveys/{id}/publish`
- `POST /api/surveys/{id}/close`

### Questions

- `POST /api/surveys/{id}/questions`
- `PUT /api/questions/{id}`
- `DELETE /api/questions/{id}`

### Options

- `POST /api/questions/{id}/options`
- `PUT /api/options/{id}`
- `DELETE /api/options/{id}`

### Responses

- `GET /api/surveys/{id}/take`
- `POST /api/surveys/{id}/responses`

### Analytics

- `GET /api/surveys/{id}/results`
- `GET /api/surveys/{id}/results/export`

## Запуск через Docker

### Требования

- Docker Desktop или совместимый Docker Engine
- Docker Compose

### Команда запуска

```bash
docker-compose up --build
```

После старта:

- API будет доступен по адресу `http://localhost:8000`
- PostgreSQL будет доступен на порту `5432`
- миграции будут выполнены автоматически
- сиды будут загружены автоматически

### Тестовые данные после сидирования

- автор: `author@example.com`
- респондент: `respondent@example.com`
- пароль у тестовых пользователей: `password`

## Локальный запуск без Docker

Нужны PHP 8.2+, Composer, PostgreSQL и расширения:

- `pdo_pgsql`
- `mbstring`
- `xml`
- `zip`
- `bcmath`

Команды:

```bash
cd src
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --force
php artisan db:seed --force
php artisan serve
```

## Миграции и сиды

```bash
cd src
php artisan migrate
php artisan db:seed
```

## Запуск тестов

Локально:

```bash
cd src
php artisan test
```

В контейнере:

```bash
docker-compose exec app php artisan test
```

## Основные сценарии проверки

1. Зарегистрировать пользователя через `POST /api/auth/register`.
2. Получить JWT через `POST /api/auth/login`.
3. Создать `draft`-опрос.
4. Добавить вопросы и варианты.
5. Опубликовать опрос.
6. Пройти опрос другим пользователем.
7. Проверить, что повторное прохождение возвращает `409 Conflict`.
8. Получить аналитику и экспорт JSON.

## Автотесты

В проекте добавлены тесты на:

- валидацию `single_choice`;
- валидацию `multiple_choice`;
- валидацию `text`;
- защиту от повторного прохождения;
- запрет редактирования опубликованного опроса.

## Важные замечания по текущему окружению разработки

В текущем локальном окружении, в котором выполнялась доработка репозитория, отсутствовали:

- `pdo_sqlite`
- `pdo_pgsql`
- `mbstring`
- Docker CLI

Поэтому локально не удалось фактически выполнить миграции, тесты и `docker-compose up` именно в этой среде. Для закрытия этого риска в репозиторий добавлены:

- Dockerfile с нужными PHP-расширениями;
- `docker-compose.yml` с PostgreSQL;
- entrypoint со стартовой миграцией и сидированием;
- конфигурация контейнера для запуска тестов.
