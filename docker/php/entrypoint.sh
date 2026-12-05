#!/bin/sh
# Laravelコンテナの起動時に実行する初期化処理。
set -eu

# Laravelがキャッシュ・ログ等を書き込むディレクトリを準備する。
mkdir -p storage/app/private storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# APP_KEY未設定の場合だけ発行する。既存の鍵は変更しない。
if ! grep -q '^APP_KEY=base64:' .env; then
  php artisan key:generate --force --no-interaction
fi

# 未適用のマイグレーションだけを適用する。
php artisan migrate --force --no-interaction

# 初期化後は指定された本来のプロセス（php-fpmなど）へ引き継ぐ。
exec "$@"
