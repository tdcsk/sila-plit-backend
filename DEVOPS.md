# Требования сервера

## Минимальные требования:
- CPU: 2 vCPU
- RAM: 4 GB
- Disk: 20 GB

## Рекомендуется:
- CPU: 4 vCPU
- RAM: 8 GB
- Disk: 40 GB

# Необходимые сервисы

## На сервере должны быть установлены:
- PHP 8.4
- Composer
- MariaDB
- Meilisearch
- Nginx
- Cron (`* * * * * php /var/www/silaopta/backend/artisan schedule:run >> /dev/null 2>&1`)

# Установка проекта

## Установка зависимостей:
composer install --no-dev --optimize-autoloader

## Создание env:
cp .env.example .env

- В ENV файле уже прописаны основные настройки проекта. Нужно изменить данные для тех пунктов, у которых есть пометка (ENV_CORRECT).

## Генерация ключа:
php artisan key:generate

- Автоматически внесет ключ в .env файл.

# Конфигурация ENV - ENV_CORRECT

## Основные переменные:
APP_ENV=production
APP_DEBUG=false
APP_URL=https://api.sila-opta.ru

## База данных:
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=`[Название БД]`
DB_USERNAME=`[Имя пользователя]`
DB_PASSWORD=`[Созданный пароль]`

## Meilisearch:
MEILISEARCH_HOST=http://127.0.0.1:7700
MEILISEARCH_KEY=`[Созданный пароль]`

# Meilisearch установка

## Установка:
curl -L https://install.meilisearch.com | sh

## Запуск:
./meilisearch --master-key=`[Созданный пароль]`

# Деплой

- Для запуска деплоя и выполнения миграций достаточно запустить bash-скрипт `deploy.sh`.
- После выполнения bash-скрипта в .env файле изменить значение с true на false для переменной `SEED_RUN`.
