# Dockerfile (root)
FROM php:8.3-fpm

# --- Build args per allineare www-data al tuo UID/GID (default 1000:1000)
ARG UID=1000
ARG GID=1000

# Allinea l'utente/gruppo www-data al tuo host (evita file root-ownership)
RUN groupmod -o -g ${GID} www-data \
 && usermod  -o -u ${UID} -g ${GID} www-data

# Dipendenze di sistema + estensioni PHP
RUN apt-get update && apt-get install -y \
    git unzip libzip-dev libpng-dev libonig-dev libxml2-dev curl \
 && docker-php-ext-install pdo pdo_mysql zip

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# HOME e cache Composer per www-data
ENV HOME=/var/www \
    COMPOSER_HOME=/var/www/.composer \
    COMPOSER_CACHE_DIR=/var/www/.composer/cache

# Prepara directory di cache Composer
RUN mkdir -p $COMPOSER_CACHE_DIR && chown -R www-data:www-data /var/www

# Lavoriamo nella root del repo montata come volume (vedi docker-compose)
WORKDIR /workspace
