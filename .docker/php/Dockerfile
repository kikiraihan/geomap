# Revisi 2026-12: tag dipersempit ke Debian 13 "trixie" (bukan tag mengambang) supaya
# rebuild tidak tiba-tiba ganti versi OS; patch PHP 8.3.x & paket keamanan Debian tetap
# masuk setiap `make update-images` (build --pull + apt-get upgrade).
FROM php:8.3-fpm-trixie

# Arguments
ARG user=geomap
ARG uid=1000

# Install system dependencies
# `apt-get upgrade` memastikan patch keamanan Debian terbaru ikut terpasang saat rebuild.
RUN apt-get update && apt-get upgrade -y && apt-get install -y --no-install-recommends \
    git \
    curl \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libonig-dev \
    libxml2-dev \
    libpq-dev \
    libzip-dev \
    libicu-dev \
    zip \
    unzip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo pdo_pgsql pgsql mbstring exif pcntl bcmath gd zip intl opcache \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Hardening php.ini (expose_php off, batas upload 20M, opcache) — revisi 2026-12
COPY .docker/php/php.ini /usr/local/etc/php/conf.d/zz-geomap.ini

# Install Composer (versi 2 terbaru, bukan `latest` yang bisa melompat major)
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Create system user
RUN useradd -G www-data,root -u $uid -d /home/$user $user \
    && mkdir -p /home/$user/.composer \
    && chown -R $user:$user /home/$user

WORKDIR /var/www

USER $user
