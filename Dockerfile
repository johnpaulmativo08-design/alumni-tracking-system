# Render deployment: PHP 8.2 + Apache serving public/. Config comes from Render environment variables
# (see docs/DEPLOY_RENDER.md) — no .env file is baked into the image.
FROM php:8.2-apache

RUN apt-get update \
 && apt-get install -y --no-install-recommends libicu-dev libzip-dev libpng-dev libfreetype6-dev libjpeg62-turbo-dev unzip git \
 && docker-php-ext-configure gd --with-freetype --with-jpeg \
 && docker-php-ext-install -j"$(nproc)" intl mysqli pdo_mysql zip gd \
 && a2enmod rewrite headers \
 && rm -rf /var/lib/apt/lists/*

# Document root = public/, and let .htaccess rewrite to index.php
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
 && sed -ri 's!AllowOverride None!AllowOverride All!g' /etc/apache2/apache2.conf \
 && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
 && printf 'upload_max_filesize=8M\npost_max_size=10M\nmemory_limit=512M\nexpose_php=Off\n' > "$PHP_INI_DIR/conf.d/app.ini"

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html

COPY composer.json composer.lock ./
# Dev packages are kept: the demo seeders use Faker (SEED_DEMO=true loads the fake dataset once).
RUN composer install --no-interaction --no-scripts --prefer-dist --optimize-autoloader

COPY . .
RUN composer dump-autoload --optimize \
 && mkdir -p public/uploads \
 && chown -R www-data:www-data writable public/uploads \
 && chmod +x docker/start.sh

CMD ["docker/start.sh"]
