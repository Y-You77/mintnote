# 【appステージ】Laravelを実行するPHP-FPMイメージ。PHPのバージョンを固定する。
FROM php:8.3.37-fpm-bookworm AS app
# Laravelが使用するPHP拡張（DB、文字処理、ZIPなど）をインストールする。
RUN apt-get update && apt-get install -y --no-install-recommends libzip-dev libicu-dev libonig-dev libsqlite3-dev unzip git \
    && docker-php-ext-install pdo_mysql pdo_sqlite mbstring zip intl bcmath opcache \
    && rm -rf /var/lib/apt/lists/*
# Composerコマンドを公式イメージからコピーする。
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
WORKDIR /var/www/html
# プロジェクトのソースコードをイメージへコピーする（変更時には再ビルドが必要）。
COPY . .
# 依存ライブラリを入れ、実行時に書き込むディレクトリの権限を整える。
RUN composer install --no-interaction --prefer-dist --optimize-autoloader \
    && mkdir -p storage/app/private storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R ug+rwX storage bootstrap/cache
# 起動時のAPP_KEY確認・DBマイグレーション処理を登録する。
COPY docker/php/entrypoint.sh /usr/local/bin/mintnote-entrypoint
RUN chmod +x /usr/local/bin/mintnote-entrypoint
ENTRYPOINT ["mintnote-entrypoint"]
CMD ["php-fpm"]

# 【webステージ】静的ファイルを返し、PHPリクエストをappへ転送するNginx。
FROM nginx:1.27-alpine AS web
COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf
COPY --from=app /var/www/html/public /var/www/html/public
