FROM php:8.5-fpm-alpine AS php-base

RUN apk add --no-cache \
    bash \
    curl \
    git \
    icu-dev \
    libpng-dev \
    libxml2-dev \
    libzip-dev \
    oniguruma-dev \
    postgresql-dev \
    zip \
    unzip

RUN docker-php-ext-install \
    pdo \
    pdo_pgsql \
    pgsql \
    mbstring \
    exif \
    pcntl \
    bcmath \
    gd \
    intl \
    zip

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-interaction --prefer-dist

FROM node:26-alpine AS assets

RUN apk add --no-cache \
    php85 \
    php85-cli \
    php85-phar \
    php85-mbstring \
    php85-xml \
    php85-tokenizer \
    php85-ctype \
    php85-dom \
    php85-simplexml \
    php85-iconv \
    php85-pdo \
    php85-pdo_pgsql \
    && ln -sf /usr/bin/php85 /usr/bin/php

WORKDIR /app

COPY package*.json ./
RUN npm ci

COPY . .
COPY --from=php-base /var/www/html/vendor ./vendor
RUN rm -f public/hot && npm run build

FROM php-base AS final

WORKDIR /var/www/html

COPY . .
COPY --from=assets /app/public/build ./public/build
RUN rm -f public/hot

RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

EXPOSE 9000
CMD ["php-fpm"]