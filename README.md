# Dance Studio Booking API (Laravel)

REST API системы записи на занятия в студии танцев.

## 1. Предметная область
Проект автоматизирует работу студии танцев:
- управление залами, направлениями и расписанием занятий;
- запись пользователей на занятия с учетом лимита мест;
- отзывы и рейтинг завершенных занятий;
- разделение доступа по ролям `admin` и `user`.

## 2. Стек технологий
- PHP 8.3
- Laravel 13
- Eloquent ORM
- MySQL 8
- JWT (`tymon/jwt-auth`)
- PHPUnit / Laravel Feature Tests
- Swagger / OpenAPI (`darkaonline/l5-swagger`)
- Docker + docker-compose

## 3. Роли и доступ
- `admin`:
  - полный CRUD для `halls`, `dance_styles`, `classes`;
  - просмотр всех бронирований;
  - отмена любого бронирования.
- `user`:
  - просмотр залов, стилей и занятий;
  - поиск/фильтрация/пагинация занятий;
  - запись на занятия и отмена своих бронирований;
  - просмотр только своих бронирований;
  - отзывы по правилам домена.

## 4. Сущности
- `users`: пользователи системы.
- `halls`: залы студии.
- `dance_styles`: направления танцев.
- `classes`: занятия.
- `bookings`: записи пользователей на занятия.
- `reviews`: отзывы пользователей о занятиях.

## 5. Бизнес-правила
1. JWT-регистрация/авторизация.
2. Роли `admin` и `user`.
3. В одном зале нельзя создать пересекающиеся по времени занятия в один день.
4. Нельзя записаться на одно занятие дважды.
5. Нельзя записаться при отсутствии свободных мест.
6. Отзыв можно оставить только если:
   - есть бронирование на занятие;
   - занятие завершено;
   - отзыв еще не оставлялся этим пользователем.
7. В выдаче занятий рассчитывается средний рейтинг.
8. Доступны расписания: на день и на неделю.
9. Поддержаны поиск, фильтрация и пагинация.

## 6. ER-диаграмма
- PNG: [docs/er-diagram.png](docs/er-diagram.png)
- DBML: [docs/er-diagram.dbml](docs/er-diagram.dbml)

## 7. Основные эндпоинты
### AUTH
- `POST /api/register`
- `POST /api/login`
- `GET /api/me`

### HALLS
- `GET /api/halls`
- `GET /api/halls/{id}`
- `POST /api/halls` (admin)
- `PUT /api/halls/{id}` (admin)
- `DELETE /api/halls/{id}` (admin)

### DANCE STYLES
- `GET /api/dance-styles`
- `GET /api/dance-styles/{id}`
- `POST /api/dance-styles` (admin)
- `PUT /api/dance-styles/{id}` (admin)
- `DELETE /api/dance-styles/{id}` (admin)

### CLASSES
- `GET /api/classes`
- `GET /api/classes/{id}`
- `POST /api/classes` (admin)
- `PUT /api/classes/{id}` (admin)
- `DELETE /api/classes/{id}` (admin)
- `GET /api/classes/schedule/day?date=YYYY-MM-DD`
- `GET /api/classes/schedule/week?start_date=YYYY-MM-DD`
- `GET /api/classes/search?search=...&dance_style_id=...&hall_id=...&level=...`

### BOOKINGS
- `GET /api/bookings/my`
- `GET /api/bookings` (admin)
- `POST /api/bookings`
- `DELETE /api/bookings/{id}`

### REVIEWS
- `GET /api/classes/{id}/reviews`
- `POST /api/classes/{id}/reviews`

## 8. Локальный запуск (без Docker)
1. Перейти в `src`:
   ```bash
   cd src
   ```
2. Установить зависимости:
   ```bash
   composer install
   ```
3. Подготовить окружение:
   ```bash
   cp .env.example .env
   php artisan key:generate
   php artisan jwt:secret
   ```
4. Настроить MySQL в `.env`.
5. Выполнить миграции и сиды:
   ```bash
   php artisan migrate --seed
   ```
6. Сгенерировать Swagger:
   ```bash
   php artisan l5-swagger:generate
   ```
7. Запустить сервер:
   ```bash
   php artisan serve
   ```

## 9. Запуск через Docker
1. Скопировать пример окружения:
   ```bash
   cp src/.env.example src/.env
   ```
2. Поднять контейнеры:
   ```bash
   docker-compose up --build
   ```
3. API будет доступен: `http://localhost:8000`
4. MySQL используется только внутри docker-сети (порт наружу не публикуется), поэтому конфликта с локальным `3306` нет.

## 10. Миграции и сидирование
```bash
cd src
php artisan migrate --seed
```

## 11. Тесты
```bash
cd src
php artisan test
```

## 12. Swagger / OpenAPI
1. Сгенерировать документацию:
   ```bash
   cd src
   php artisan l5-swagger:generate
   ```
2. Открыть UI:
   - `http://localhost:8000/api/documentation`

## 13. Тестовые пользователи
Создаются сидером:
- admin:
  - email: `admin@example.com`
  - password: `password`
- user:
  - email: `user@example.com`
  - password: `password`

## 14. Примечания по API
- Единый JSON-формат ответов.
- Валидация через Form Request.
- Защищенные маршруты используют JWT Bearer Token.
- Для конфликтов бронирования/расписания используется `409 Conflict`.
- Для списков поддерживаются единые параметры пагинации/сортировки:
  - `per_page`
  - `sort_by`
  - `sort_dir` (`asc` / `desc`)
