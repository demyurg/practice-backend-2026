# Survey API

REST API сервиса опросов и голосований для преддипломной практики по бэкенд-разработке.

## О проекте

Survey API позволяет:

- регистрировать и авторизовывать пользователей;
- создавать опросы и управлять их жизненным циклом;
- добавлять вопросы типов `single_choice`, `multiple_choice`, `text`;
- проходить опубликованные опросы;
- собирать аналитику по результатам;
- экспортировать результаты в JSON.

Один и тот же пользователь может одновременно быть автором своих опросов и респондентом в чужих.

## Предметная область

Система работает со следующими сущностями:

- `users` — пользователи системы;
- `surveys` — опросы;
- `questions` — вопросы внутри опроса;
- `question_options` — варианты ответов для вопросов с выбором;
- `survey_responses` — факт прохождения опроса пользователем;
- `answers` — конкретные ответы респондента.

Статусы опроса:

- `draft` — черновик, структуру можно менять;
- `published` — опубликован, доступен для прохождения;
- `closed` — закрыт, новые ответы не принимаются.

## Роли и доступ

- Гость может только зарегистрироваться и войти.
- Аутентифицированный пользователь может создавать опросы.
- Автор управляет только своими опросами и видит аналитику только по ним.
- Респондент может пройти опубликованный опрос только один раз.

Подробная матрица доступа: [docs/roles-and-permissions.md](docs/roles-and-permissions.md)

## Технологический стек

- PHP 8.2+
- Laravel 12
- PostgreSQL
- JWT-аутентификация
- Docker / Docker Compose
- PHPUnit
- OpenAPI / Swagger

## Структура репозитория

```text
.
|-- README.md
|-- docs/
|   |-- api-contract.md
|   |-- database-schema.md
|   |-- er-diagram.dbml
|   |-- er-diagram.png
|   |-- project-audit.md
|   `-- roles-and-permissions.md
|-- src/
|   |-- app/
|   |-- bootstrap/
|   |-- config/
|   |-- database/
|   |-- public/
|   |-- resources/
|   |-- routes/
|   `-- tests/
`-- projects/
```

## Документы checkpoint 1

- Аудит и рабочий план: [docs/project-audit.md](docs/project-audit.md)
- ER-диаграмма: `docs/er-diagram.png`
- Описание схемы БД: [docs/database-schema.md](docs/database-schema.md)
- Матрица ролей: [docs/roles-and-permissions.md](docs/roles-and-permissions.md)
- API-контракт: [docs/api-contract.md](docs/api-contract.md)

## Список API-эндпоинтов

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

### Questions

- `POST /api/surveys/{id}/questions`
- `PUT /api/questions/{id}`
- `DELETE /api/questions/{id}`

### Options

- `POST /api/questions/{id}/options`
- `PUT /api/options/{id}`
- `DELETE /api/options/{id}`

### Survey lifecycle

- `POST /api/surveys/{id}/publish`
- `POST /api/surveys/{id}/close`

### Responses

- `GET /api/surveys/{id}/take`
- `POST /api/surveys/{id}/responses`

### Analytics

- `GET /api/surveys/{id}/results`
- `GET /api/surveys/{id}/results/export`

## Как запустить

На текущем этапе репозиторий приведён к завершённому checkpoint 1: документация и миграции подготовлены, но прикладная логика API, JWT, Docker и тесты ещё находятся в реализации.

Базовые команды для Laravel-проекта в `src/`:

```bash
cd src
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Для целевого сценария проект будет запускаться через Docker Compose с PostgreSQL после завершения следующих этапов.

## Статус реализации

### Уже выполнено

- проведён аудит текущего состояния репозитория;
- описана предметная область и целевая архитектура;
- оформлены ER-диаграмма, схема БД, роли и API-контракт;
- добавлены миграции основных сущностей Survey API.

### В работе

- JWT-аутентификация;
- CRUD опросов, вопросов и вариантов;
- жизненный цикл опросов и прохождение;
- аналитика и экспорт;
- тесты, OpenAPI и Docker.
