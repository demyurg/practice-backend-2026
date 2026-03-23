FROM php:8.3-cli

WORKDIR /var/www/html

RUN apt-get update \
    && apt-get install -y git unzip libzip-dev libicu-dev \
    && docker-php-ext-install pdo pdo_mysql intl zip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY ./src /var/www/html

RUN composer install --no-interaction --prefer-dist

EXPOSE 8000

CMD ["sh", "-c", "php artisan key:generate --force && php artisan jwt:secret --force && php artisan migrate --seed --force && php artisan l5-swagger:generate && php artisan serve --host=0.0.0.0 --port=8000"]
