FROM php:8.3-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends unzip libonig-dev \
    && docker-php-ext-install mbstring pdo_mysql opcache \
    && a2enmod rewrite remoteip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
COPY deploy/apache.conf /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/html
COPY . .
RUN mkdir -p bootstrap/cache storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs \
    && COMPOSER_ALLOW_SUPERUSER=1 composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction \
    && chown -R www-data:www-data bootstrap/cache storage
