FROM php:8.2-apache

ARG PORT=8080
ENV PORT=${PORT}

# Ekstensi PHP yang dibutuhkan Laravel dan aplikasi booking.
RUN apt-get update \
    && apt-get install -y --no-install-recommends ca-certificates libonig-dev libpq-dev libzip-dev unzip \
    && docker-php-ext-install -j"$(nproc)" pdo_mysql pdo_pgsql mbstring bcmath opcache \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .

# Arahkan Apache ke public/. Port dideteksi ulang saat start oleh entrypoint.
RUN composer install --no-dev --prefer-dist --no-interaction --no-progress --optimize-autoloader \
    && sed -ri "s#DocumentRoot /var/www/html#DocumentRoot /var/www/html/public#g; s#<Directory /var/www/html>#<Directory /var/www/html/public>#g; s/AllowOverride None/AllowOverride All/g" /etc/apache2/sites-available/000-default.conf \
    && chmod +x docker/entrypoint.sh \
    && chown -R www-data:www-data storage bootstrap/cache

EXPOSE 8080

ENTRYPOINT ["docker/entrypoint.sh"]
CMD ["apache2-foreground"]
