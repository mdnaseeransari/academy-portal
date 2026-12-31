# Stage 1: Install production PHP dependencies (used at runtime and for Tailwind CSS scanning)
FROM php:8.3-cli AS composer_deps

RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    unzip \
    libzip-dev \
    && docker-php-ext-install zip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --no-scripts

COPY . .
RUN mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views bootstrap/cache \
    && composer dump-autoload --no-dev --optimize --no-scripts


# Stage 2: Build frontend assets with Node 22 (with vendor files needed by Tailwind)
FROM node:22-slim AS assets

WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci

COPY resources ./resources
COPY tailwind.config.js postcss.config.js vite.config.js ./
COPY --from=composer_deps /app/vendor ./vendor

RUN npm run build


# Stage 3: Production Apache + PHP 8.3 runtime
FROM php:8.3-apache

RUN apt-get update && apt-get install -y --no-install-recommends \
    libpq-dev \
    libzip-dev \
    && docker-php-ext-install pdo pdo_pgsql zip \
    && rm -rf /var/lib/apt/lists/*

# Enable mod_rewrite for public/.htaccess; keep mod_remoteip disabled so Laravel TrustProxies handles proxy IPs
RUN a2enmod rewrite

# Harden PHP upload and error configuration
RUN { \
        echo "upload_max_filesize=6M"; \
        echo "post_max_size=8M"; \
        echo "display_errors=Off"; \
        echo "expose_php=Off"; \
    } > /usr/local/etc/php/conf.d/security.ini

# Serve only /app/public with AllowOverride All for Laravel's .htaccess
RUN sed -ri 's!/var/www/html!/app/public!g' /etc/apache2/sites-available/000-default.conf \
    && { \
        echo "<Directory /app>"; \
        echo "    Require all denied"; \
        echo "</Directory>"; \
        echo "<Directory /app/public>"; \
        echo "    Options -Indexes +FollowSymLinks"; \
        echo "    AllowOverride All"; \
        echo "    Require all granted"; \
        echo "</Directory>"; \
        echo "ServerTokens Prod"; \
        echo "ServerSignature Off"; \
    } > /etc/apache2/conf-available/laravel.conf \
    && a2enconf laravel

WORKDIR /app

COPY . .
COPY --from=composer_deps /app/vendor ./vendor
COPY --from=assets /app/public/build ./public/build

RUN mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && rm -f bootstrap/cache/*.php \
    && php artisan package:discover --ansi \
    && chown -R www-data:www-data /app/storage /app/bootstrap/cache \
    && chmod -R ug+rwx /app/storage /app/bootstrap/cache

EXPOSE 10000

CMD ["sh", "-c", "PORT=${PORT:-10000}; sed -ri \"s/^Listen [0-9]+/Listen ${PORT}/\" /etc/apache2/ports.conf && sed -ri \"s/<VirtualHost \\*:[0-9]+>/<VirtualHost *:${PORT}>/\" /etc/apache2/sites-available/000-default.conf && mkdir -p /app/storage/framework/cache /app/storage/framework/sessions /app/storage/framework/views /app/storage/logs /app/bootstrap/cache && php artisan migrate --force && chown -R www-data:www-data /app/storage /app/bootstrap/cache && chmod -R ug+rwx /app/storage /app/bootstrap/cache && exec apache2-foreground"]
