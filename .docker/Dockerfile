FROM php:8.3-fpm-alpine

RUN apk add --no-cache \
    icu-dev \
    zlib-dev \
    libpng-dev \
    libjpeg-turbo-dev \
    libwebp-dev \
    libxpm-dev \
    libzip-dev \
    freetype-dev \
    oniguruma-dev \
    libxml2-dev \
    postgresql-dev \
    git \
    curl \
    linux-headers

RUN docker-php-ext-install -j$(nproc) \
    pdo pdo_pgsql pdo_mysql opcache intl zip xml simplexml mbstring gd

RUN docker-php-ext-configure gd \
    --with-freetype \
    --with-jpeg \
    --with-webp \
    --with-xpm

RUN pecl install xdebug \
    && docker-php-ext-enable xdebug

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
