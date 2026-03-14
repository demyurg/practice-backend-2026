# Схема базы данных Survey API

## Общая модель

Система строится вокруг опроса (`surveys`), который создаёт пользователь (`users`). Опрос состоит из вопросов (`questions`). Для вопросов с выбором используются варианты ответов (`question_options`). Прохождение опроса фиксируется сущностью `survey_responses`, а конкретные ответы пользователя хранятся в таблице `answers`.

## Таблицы

### `users`

Пользователи системы. Один пользователь может быть одновременно автором опросов и респондентом.

Поля:

- `id` bigint, PK
- `name` varchar(255)
- `email` varchar(255), unique
- `password` varchar(255)
- `created_at`, `updated_at`

### `surveys`

Опросы, созданные авторами.

Поля:

- `id` bigint, PK
- `author_id` bigint, FK -> `users.id`
- `title` varchar(255)
- `description` text, nullable
- `status` varchar(20), значения: `draft`, `published`, `closed`
- `published_at` timestamp, nullable
- `closed_at` timestamp, nullable
- `created_at`, `updated_at`

Ограничения:

- новый опрос создаётся в статусе `draft`
- `author_id` обязателен
- `status` ограничен списком допустимых значений

### `questions`

Вопросы, принадлежащие опросу.

Поля:

- `id` bigint, PK
- `survey_id` bigint, FK -> `surveys.id`
- `text` text
- `type` varchar(30), значения: `single_choice`, `multiple_choice`, `text`
- `position` unsigned integer
- `is_required` boolean, default `true`
- `created_at`, `updated_at`

Ограничения:

- в пределах одного опроса значение `position` уникально
- `type` ограничен списком допустимых значений

### `question_options`

Варианты ответов для вопросов с выбором.

Поля:

- `id` bigint, PK
- `question_id` bigint, FK -> `questions.id`
- `label` varchar(255)
- `position` unsigned integer
- `created_at`, `updated_at`

Ограничения:

- в пределах одного вопроса значение `position` уникально
- варианты разрешены только для вопросов типов `single_choice` и `multiple_choice`

### `survey_responses`

Факт прохождения опроса конкретным пользователем.

Поля:

- `id` bigint, PK
- `survey_id` bigint, FK -> `surveys.id`
- `respondent_id` bigint, FK -> `users.id`
- `submitted_at` timestamp
- `created_at`, `updated_at`

Ограничения:

- уникальная пара `survey_id + respondent_id`
- ответы можно отправлять только для опубликованного и не закрытого опроса

### `answers`

Конкретные ответы пользователя на вопросы в рамках одного прохождения.

Поля:

- `id` bigint, PK
- `survey_response_id` bigint, FK -> `survey_responses.id`
- `question_id` bigint, FK -> `questions.id`
- `question_option_id` bigint, FK -> `question_options.id`, nullable
- `text_answer` text, nullable
- `created_at`, `updated_at`

Ограничения:

- для `single_choice` ожидается ровно одна запись с заполненным `question_option_id`
- для `multiple_choice` ожидается одна или несколько записей с заполненным `question_option_id`
- для `text` ожидается одна запись с непустым `text_answer`
- `question_option_id` и `text_answer` не должны одновременно содержать значения

## Связи

- `users 1:N surveys`
- `surveys 1:N questions`
- `questions 1:N question_options`
- `surveys 1:N survey_responses`
- `users 1:N survey_responses`
- `survey_responses 1:N answers`
- `questions 1:N answers`
- `question_options 1:N answers`

## Правила целостности

1. Структура опроса (`surveys`, `questions`, `question_options`) редактируется только в статусе `draft`.
2. После публикации запрещены добавление, изменение и удаление вопросов и вариантов.
3. Один пользователь может пройти конкретный опрос только один раз.
4. Автор видит аналитику только по своим опросам.
5. Для текстового вопроса наличие записей в `question_options` запрещено на уровне приложения.

## Замечания по реализации

- Перечисления статусов и типов вопросов будут дополнительно валидироваться на уровне Laravel.
- Для внешних ключей планируется каскадное удаление дочерних сущностей опроса.
- Для таблицы `answers` бизнес-правила по допустимым комбинациям полей будут обеспечиваться приложением и тестами.
