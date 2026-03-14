# API-контракт Survey API

## Общие правила

- Базовый префикс API: `/api`
- Формат обмена: `application/json`
- Аутентификация: `Authorization: Bearer <jwt>`
- Все защищённые эндпоинты требуют JWT
- Время указывается в ISO 8601

## Единый формат ответов

### Успешный ответ

```json
{
  "data": {},
  "meta": {},
  "message": "Текстовое описание результата"
}
```

### Ошибка

```json
{
  "message": "Описание ошибки",
  "errors": {
    "field": [
      "Текст ошибки валидации"
    ]
  }
}
```

## Auth

### `POST /api/auth/register`

Регистрация пользователя.

Тело запроса:

```json
{
  "name": "Иван Иванов",
  "email": "ivan@example.com",
  "password": "password",
  "password_confirmation": "password"
}
```

Ответы:

- `201 Created` — пользователь зарегистрирован, возвращён JWT и профиль
- `422 Unprocessable Entity` — ошибка валидации

### `POST /api/auth/login`

Аутентификация пользователя.

Тело запроса:

```json
{
  "email": "ivan@example.com",
  "password": "password"
}
```

Ответы:

- `200 OK` — возвращён JWT и профиль
- `401 Unauthorized` — неверные учётные данные

### `GET /api/auth/me`

Текущий пользователь.

Ответы:

- `200 OK`
- `401 Unauthorized`

## Surveys

### `GET /api/surveys`

Список опросов с пагинацией, фильтрацией и сортировкой.

Параметры запроса:

- `filter=my` — только мои опросы
- `filter=active` — опубликованные опросы
- `filter=closed` — закрытые опросы
- `sort=-created_at|created_at|-responses_count|responses_count`
- `page`, `per_page`

Ответы:

- `200 OK`

### `POST /api/surveys`

Создание опроса.

Тело запроса:

```json
{
  "title": "Опрос по качеству сервиса",
  "description": "Короткая анкета по итогам обращения"
}
```

Ответы:

- `201 Created`
- `401 Unauthorized`
- `422 Unprocessable Entity`

### `GET /api/surveys/{id}`

Получение опроса.

Правила доступа:

- автор может видеть свой опрос в любом статусе;
- остальные пользователи видят только опубликованные и закрытые опросы.

Ответы:

- `200 OK`
- `401 Unauthorized`
- `403 Forbidden`
- `404 Not Found`

### `PUT /api/surveys/{id}`

Обновление метаданных опроса.

Доступ:

- только автор;
- только для `draft`.

Тело запроса:

```json
{
  "title": "Обновлённый заголовок",
  "description": "Обновлённое описание"
}
```

Ответы:

- `200 OK`
- `401 Unauthorized`
- `403 Forbidden`
- `404 Not Found`
- `409 Conflict`
- `422 Unprocessable Entity`

### `DELETE /api/surveys/{id}`

Удаление опроса.

Доступ:

- только автор;
- только для `draft`.

Ответы:

- `204 No Content`
- `401 Unauthorized`
- `403 Forbidden`
- `404 Not Found`
- `409 Conflict`

## Questions

### `POST /api/surveys/{id}/questions`

Добавление вопроса в опрос.

Тело запроса:

```json
{
  "text": "Как вы оцениваете скорость ответа?",
  "type": "single_choice",
  "position": 1,
  "is_required": true
}
```

Ответы:

- `201 Created`
- `401 Unauthorized`
- `403 Forbidden`
- `404 Not Found`
- `409 Conflict`
- `422 Unprocessable Entity`

### `PUT /api/questions/{id}`

Изменение вопроса.

Ответы:

- `200 OK`
- `401 Unauthorized`
- `403 Forbidden`
- `404 Not Found`
- `409 Conflict`
- `422 Unprocessable Entity`

### `DELETE /api/questions/{id}`

Удаление вопроса.

Ответы:

- `204 No Content`
- `401 Unauthorized`
- `403 Forbidden`
- `404 Not Found`
- `409 Conflict`

## Options

### `POST /api/questions/{id}/options`

Добавление варианта ответа.

Тело запроса:

```json
{
  "label": "Отлично",
  "position": 1
}
```

Дополнительные правила:

- для `text`-вопроса создание варианта запрещено;
- родительский опрос должен находиться в статусе `draft`.

Ответы:

- `201 Created`
- `401 Unauthorized`
- `403 Forbidden`
- `404 Not Found`
- `409 Conflict`
- `422 Unprocessable Entity`

### `PUT /api/options/{id}`

Изменение варианта ответа.

Ответы:

- `200 OK`
- `401 Unauthorized`
- `403 Forbidden`
- `404 Not Found`
- `409 Conflict`
- `422 Unprocessable Entity`

### `DELETE /api/options/{id}`

Удаление варианта ответа.

Ответы:

- `204 No Content`
- `401 Unauthorized`
- `403 Forbidden`
- `404 Not Found`
- `409 Conflict`

## Survey lifecycle

### `POST /api/surveys/{id}/publish`

Публикация опроса.

Дополнительные правила:

- доступно только для `draft`;
- перед публикацией опрос должен содержать минимум один вопрос;
- вопросы с выбором должны иметь минимум один вариант ответа.

Ответы:

- `200 OK`
- `401 Unauthorized`
- `403 Forbidden`
- `404 Not Found`
- `409 Conflict`

### `POST /api/surveys/{id}/close`

Закрытие опубликованного опроса.

Ответы:

- `200 OK`
- `401 Unauthorized`
- `403 Forbidden`
- `404 Not Found`
- `409 Conflict`

## Responses

### `GET /api/surveys/{id}/take`

Получение опубликованного опроса для прохождения.

Возвращает:

- метаданные опроса;
- список вопросов;
- варианты ответов для вопросов с выбором.

Ответы:

- `200 OK`
- `401 Unauthorized`
- `404 Not Found`
- `409 Conflict`

### `POST /api/surveys/{id}/responses`

Отправка ответов на опрос.

Тело запроса:

```json
{
  "answers": [
    {
      "question_id": 10,
      "option_ids": [55]
    },
    {
      "question_id": 11,
      "option_ids": [60, 61]
    },
    {
      "question_id": 12,
      "text_answer": "Нужна более подробная инструкция"
    }
  ]
}
```

Правила валидации:

- `single_choice` — ровно один `option_id`
- `multiple_choice` — один или более `option_id`
- `text` — непустой `text_answer`
- вопросы должны принадлежать опросу
- варианты должны принадлежать соответствующему вопросу
- один пользователь может отправить ответы только один раз

Ответы:

- `201 Created`
- `401 Unauthorized`
- `404 Not Found`
- `409 Conflict`
- `422 Unprocessable Entity`

## Analytics

### `GET /api/surveys/{id}/results`

Аналитика по опросу автора.

Возвращает:

- количество респондентов;
- статистику по вариантам ответов;
- проценты по каждому варианту;
- список текстовых ответов.

Ответы:

- `200 OK`
- `401 Unauthorized`
- `403 Forbidden`
- `404 Not Found`

### `GET /api/surveys/{id}/results/export`

Экспорт аналитики в JSON-файл или JSON-ответ.

Ответы:

- `200 OK`
- `401 Unauthorized`
- `403 Forbidden`
- `404 Not Found`

## Сводка кодов ответов

- `200 OK` — успешное чтение, обновление, публикация, закрытие, аналитика
- `201 Created` — успешное создание ресурса или отправка ответов
- `204 No Content` — успешное удаление
- `401 Unauthorized` — отсутствует или невалиден JWT
- `403 Forbidden` — действие запрещено текущему пользователю
- `404 Not Found` — сущность не найдена
- `409 Conflict` — действие конфликтует с состоянием ресурса или бизнес-правилом
- `422 Unprocessable Entity` — ошибка валидации входных данных
