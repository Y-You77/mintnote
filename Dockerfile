# 【共通ステージ】Laravelを実行するPHP-FPM環境（開発・本番共通）。
FROM php:8.3.37-fpm-bookworm AS php-base

# Laravelに必要なPHP拡張とComposerを準備する。
RUN apt-get update && apt-get install -y --no-install-recommends libzip-dev libicu-dev libonig-dev libsqlite3-dev unzip git \
    && docker-php-ext-install pdo_mysql pdo_sqlite mbstring zip intl bcmath opcache \
    && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
WORKDIR /var/www/html

# アプリのコードと起動処理を配置する（.envは.dockerignoreで除外）。
COPY . .
COPY docker/php/entrypoint.sh /usr/local/bin/mintnote-entrypoint

# Laravelの書き込み先を作り、PHP-FPMユーザーに権限を与える。
RUN mkdir -p storage/app/private storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R ug+rwX storage bootstrap/cache \
    && chmod +x /usr/local/bin/mintnote-entrypoint
ENTRYPOINT ["mintnote-entrypoint"]
CMD ["php-fpm"]

# 【開発・テストステージ】これまでのComposeのtarget: appが使用する。
# PHPUnitなどの開発用依存パッケージを含むため、自動テストを引き続き実行できる。
FROM php-base AS app
RUN composer install --no-interaction --prefer-dist --optimize-autoloader

# 【本番ステージ】AWSではComposeのapp.build.targetをapp-prodに指定する。
# PHPUnitなどrequire-devに含まれる依存パッケージをインストールしない。
FROM php-base AS app-prod
ENV APP_ENV=production
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --classmap-authoritative

# 【Webステージ】静的ファイルを配信し、PHPリクエストをappへ転送するNginx。
# 現時点ではローカル用HTTP設定を使用。HTTPSの終端方式は別途決定する。
FROM nginx:1.27-alpine AS web
COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf
COPY --from=php-base /var/www/html/public /var/www/html/public
