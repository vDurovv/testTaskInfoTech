# Запуск Yii2 Advanced в Docker

## Требования

- Docker и Docker Compose
- Порт 8080 (frontend), 8081 (backend), 3306 (MySQL) свободны

### macOS: если `docker` не находится (command not found)

Docker Desktop ставит CLI в папку приложения. Добавьте в PATH (в `~/.zshrc`):

```bash
echo 'export PATH="/Applications/Docker.app/Contents/Resources/bin:$PATH"' >> ~/.zshrc
source ~/.zshrc
```

Запустите Docker Desktop: **Программы → Docker** (или `open -a Docker`), затем проверьте: `docker --version`.

## Быстрый старт

### 1. Переменные окружения (опционально)

```bash
cp .env.example .env
# При необходимости отредактируйте .env
```

### 2. Запуск контейнеров

```bash
docker compose up -d --build
```

### 3. Установка зависимостей (если папки vendor нет или она пустая)

При первом запуске или после клонирования репозитория выполните в контейнере:

```bash
docker compose run --rm php composer install
```

### 4. Миграции БД

```bash
docker compose run --rm php php yii migrate --interactive=0
```

Или интерактивно:

```bash
docker compose exec php php yii migrate
```

### 5. Открыть в браузере

- **Frontend:** http://localhost:8080  
- **Backend:** http://localhost:8081  

---

## Разработка: изменения без пересборки

- Папка проекта смонтирована в контейнер (`.:/var/www/html`), поэтому **изменения в коде (PHP, конфиги, вьюхи) сразу видны** — перезапуск и пересборка не нужны.
- В dev отключён opcache (`docker/php/conf.d/dev.ini`), поэтому PHP при каждом запросе читает актуальные файлы.
- Пересобирать образ (`docker compose build`) нужно только если меняете **Dockerfile** или **composer.json** (зависимости). После смены зависимостей: `docker compose run --rm php composer install`.

## Сервисы

| Сервис | Образ/сборка | Порты | Описание |
|--------|----------------|-------|----------|
| **php** | Dockerfile (PHP 8.2-FPM) | 9000 (внутренний) | Приложение Yii2 |
| **nginx** | nginx:alpine | 8080→80, 8081→8081 | Веб-сервер |
| **mysql** | mysql:8.0 | 3306 | База данных |
| **phpmyadmin** | phpmyadmin/phpmyadmin | 8082 | Веб-интерфейс для MySQL |

## Полезные команды

```bash
# Логи
docker compose logs -f php
docker compose logs -f nginx

# Войти в контейнер PHP
docker compose exec php sh

# Выполнить консольную команду Yii
docker compose exec php php yii migrate
docker compose exec php php yii cache/flush-all

# Остановить
docker compose down

# Остановить и удалить данные БД
docker compose down -v
```

## База данных

По умолчанию (из `.env.example`):

- **Хост:** `mysql` (имя сервиса внутри Docker)
- **БД:** `yii2advanced`
- **Пользователь:** `yii2`
- **Пароль:** `yii2`
- **Root-пароль:** `secret`

Подключение с хоста (например, из IDE или DBeaver):

- Host: `127.0.0.1`
- Port: `3306`
- User: `yii2` / Password: `yii2`
- Database: `yii2advanced`

Конфиг приложения читает переменные `MYSQL_*` из окружения, поэтому в Docker используется БД из `docker-compose`, локально — из `common/config/main-local.php` (localhost).

## Структура Docker

```
docker/
  nginx/
    conf.d/
      default.conf   # виртуальные хосты frontend (80) и backend (8081)
.dockerignore
Dockerfile           # PHP 8.2-FPM + расширения для Yii2
docker-compose.yml
.env.example
```

## Сборка только образа (без запуска)

```bash
docker compose build
```

## 502 Bad Gateway

Если при открытии http://localhost:8080 или http://localhost:8081 видите 502:

1. **Перезапустите контейнеры** (PHP-FPM мог подняться позже nginx):
   ```bash
   docker compose down && docker compose up -d
   ```
   Подождите 10–15 секунд, затем обновите страницу.

2. **Проверьте логи PHP** — возможно, фатальная ошибка в коде или нет доступа к файлам:
   ```bash
   docker compose logs php
   ```

3. **Проверьте, что все контейнеры запущены:**
   ```bash
   docker compose ps
   ```
   У `php`, `nginx`, `mysql` должен быть статус **Up**.

4. В конфиге nginx уже выставлены таймауты и буферы для FastCGI; если 502 остаётся — пришлите вывод `docker compose logs php` (последние 30–50 строк).

## Production

Для продакшена рекомендуется:

1. Убрать лишние порты (не публиковать MySQL).
2. В `Dockerfile` оставить `composer install --no-dev`.
3. Задать сильные пароли через `.env`.
4. Использовать один сервер (один порт) и различать frontend/backend по доменам или путям.
