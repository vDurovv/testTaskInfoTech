# Yii2 Advanced — PHP-FPM
FROM php:8.1-fpm-alpine

# Установка системных зависимостей
RUN apk add --no-cache \
    libzip-dev \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    icu-dev \
    oniguruma-dev \
    linux-headers \
    $PHPIZE_DEPS

# Расширения PHP для Yii2
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo_mysql \
        intl \
        zip \
        gd \
        opcache \
        bcmath

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
ENV COMPOSER_ALLOW_SUPERUSER=1

WORKDIR /var/www/html

# Копируем зависимости
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist

# Копируем весь проект
COPY . .

# Дозагрузка autoload
RUN composer dump-autoload --optimize

# Права на runtime и assets
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 775 /var/www/html/frontend/runtime \
    /var/www/html/frontend/web/assets \
    /var/www/html/backend/runtime \
    /var/www/html/backend/web/assets \
    /var/www/html/console/runtime

# PHP настройки
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" 2>/dev/null || true
RUN echo "memory_limit=256M" >> "$PHP_INI_DIR/conf.d/memory.ini" \
    && echo "upload_max_filesize=20M" >> "$PHP_INI_DIR/conf.d/uploads.ini" \
    && echo "post_max_size=20M" >> "$PHP_INI_DIR/conf.d/uploads.ini"

EXPOSE 9000
CMD ["php-fpm"]
