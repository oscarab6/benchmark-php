FROM composer:2 AS build
WORKDIR /app

COPY composer.json composer.lock ./
RUN composer install --no-dev --prefer-dist --no-interaction --no-autoloader

COPY src/ ./src/
RUN composer dump-autoload --no-dev --optimize

FROM php:8.3-apache
WORKDIR /var/www/benchmark

RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && echo 'Listen 8080' > /etc/apache2/ports.conf

COPY <<'APACHE' /etc/apache2/sites-available/000-default.conf
<VirtualHost *:8080>
    DocumentRoot /var/www/benchmark/public
    <Directory /var/www/benchmark/public>
        AllowOverride None
        FallbackResource /index.php
    </Directory>
    CustomLog ${APACHE_LOG_DIR}/access.log combined
</VirtualHost>
APACHE

COPY --from=build /app/vendor/ ./vendor/
COPY src/ ./src/
COPY public/ ./public/

USER www-data
EXPOSE 8080
HEALTHCHECK --interval=15s --timeout=3s --start-period=5s --retries=3 \
    CMD ["php", "-r", "exit((json_decode(file_get_contents('http://127.0.0.1:8080/health'), true)['status'] ?? null) === 'UP' ? 0 : 1);"]
