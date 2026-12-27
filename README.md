# PHPAuthLesson

Проект выполнен в рамках собеседования на позицию разработчика компании «ASKONA».

## Тестовое задание: «Аутентификация на чистом PHP»

**Реализовал:** Иван Рудковский

---

## О реализации

- **PHP:** 8.2
- **БД:** MySQL
- **Роутинг:** `.htaccess` + отдельный класс роутинга
- В `docs` добавлены PDF задания и Postman-коллекция.

---

## Перед запуском

1. Установить `DocumentRoot` на корень репозитория.
2. Сформировать `.env`.
3. Запустить `migrate.php`.

---

## Структура проекта

- `docs` — Postman и задание
- `migrations` — SQL-миграции
- `public` — точка входа, JS/CSS
- `src` — директория классов
  - `Controllers` — HTTP-обработчики
  - `Database` — соединение с БД
  - `Dto` — объект хранения данных пользователя
  - `Helper` — класс вызова Template
  - `Http` — классы роутинга, запроса и ответа
  - `Middleware` — валидаторы запроса
  - `Repositories` — классы SQL-запросов
  - `Security` — CSRF-валидатор
  - `Services` — основная Auth-логика
  - `Validation` — валидаторы обрабатываемых данных

---

## ENV

```dotenv
# Хост SQL
DB_HOST=...
# Порт SQL
DB_PORT=3306
# Имя базы данных
DB_NAME=auth_local
# Пользователь SQL
DB_USER=root
# Пароль пользователя SQL
DB_PASSWORD=

#максимум запросов с одного IP
RATE_LIMIT_DDOS_LIMIT=100
# Длительность интервала DDoS-лимита в секундах
RATE_LIMIT_DDOS_INTERVAL=60

# максимум попыток авторизации по IP + логин
RATE_LIMIT_LOGIN_LIMIT=5
# Длительность интервала login-лимита в секундах
RATE_LIMIT_LOGIN_INTERVAL=900
```
