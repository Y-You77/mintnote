FROM php:8.3.37-fpm-bookworm AS app
RUN apt-get update && apt-get install -y --no-install-recommends libzip-dev libicu-dev libonig-dev libsqlite3-dev unzip git \
    && docker-php-ext-install pdo_mysql pdo_sqlite mbstring zip intl bcmath opcache \
    && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
WORKDIR /var/www/html
COPY . .
RUN composer install --no-interaction --prefer-dist --optimize-autoloader \
    && mkdir -p storage/app/private storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R ug+rwX storage bootstrap/cache
COPY docker/php/entrypoint.sh /usr/local/bin/mintnote-entrypoint
RUN chmod +x /usr/local/bin/mintnote-entrypoint
ENTRYPOINT ["mintnote-entrypoint"]
CMD ["php-fpm"]

FROM nginx:1.27-alpine AS web
COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf
COPY --from=app /var/www/html/public /var/www/html/public
