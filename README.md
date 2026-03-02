# Booking API — Система бронирования переговорных комнат

## О проекте

Система бронирования переговорных комнат в офисном здании. Реализовано 3 чекпоинта.

### Реализованные чекпоинты

1. **Проектирование и старт** ✅
   - ER-диаграмма в `docs/er.png`
   - Список эндпоинтов API
   - Миграции для PostgreSQL

2. **Авторизация и базовый CRUD** ✅
   - JWT-аутентификация
   - CRUD ресурсов (только админ)
   - Валидация данных

3. **Бронирование** ✅
   - Создание бронирований
   - Проверка пересечений по времени
   - Отмена бронирований

---

## Стек

- **Backend:** PHP 8.4 + Laravel 11
- **Database:** PostgreSQL 15
- **Auth:** JWT (tymon/jwt-auth)
- **Docker:** Docker + Docker Compose

---

## Запуск

```bash
# Клонирование репозитория
git clone <repo-url>
cd practice-backend-2026

# Запуск через Docker
docker-compose up -d

# API доступно на http://localhost:8081
```

---

## API Endpoints

### Аутентификация
- `POST /api/auth/register` — Регистрация
- `POST /api/auth/login` — Вход
- `POST /api/auth/logout` — Выход
- `GET /api/auth/me` — Текущий пользователь

### Ресурсы (публичные)
- `GET /api/resources` — Список ресурсов
- `GET /api/resources/{id}` — Ресурс
- `GET /api/resources/{id}/schedule` — Расписание

### Ресурсы (админ)
- `GET /api/admin/resources` — Список
- `POST /api/admin/resources` — Создать
- `GET /api/admin/resources/{id}` — Получить
- `PUT /api/admin/resources/{id}` — Обновить
- `DELETE /api/admin/resources/{id}` — Удалить

### Бронирования
- `GET /api/bookings` — Мои бронирования
- `POST /api/bookings` — Создать
- `DELETE /api/bookings/{id}` — Отменить

---

## Тестовые пользователи

| Роль | Email | Пароль |
|------|-------|--------|
| Администратор | admin@booking.local | password |
| Пользователь | user@booking.local | password |

---