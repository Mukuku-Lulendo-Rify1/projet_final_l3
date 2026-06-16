FROM php:8.3-fpm

RUN apt-get update && apt-get install -y \
    git unzip zip curl libpq-dev libzip-dev

RUN docker-php-ext-install pdo pdo_pgsql zip

WORKDIR /var/www

# install composer proprement
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY . .

RUN composer install

CMD ["php-fpm"]