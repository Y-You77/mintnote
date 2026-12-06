#!/bin/sh
# Laravelコンテナ起動時の共通処理。開発と本番で初期化動作を分ける。
set -eu
cd /var/www/html

# .envがない環境では誤った初期化をせず、原因を明確にして停止する。
if [ ! -f .env ]; then
  echo "ERROR: /var/www/html/.env がありません。環境用の.envを先に用意してください。" >&2
  exit 1
fi

# Laravelの書き込み先を準備する。既存のstorageボリュームも対象。
mkdir -p storage/app/private storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# 本番はDockerfileのapp-prodステージでAPP_ENV=productionを設定する。
# .env側のAPP_ENV指定も確認し、ローカルで誤って本番設定を使った場合も保護する。
if [ "${APP_ENV:-}" = "production" ] || grep -Eq '^APP_ENV=production[[:space:]]*$' .env; then
  # 本番のAPP_KEYはデプロイ前に作成し、起動時に上書き・自動生成しない。
  if ! grep -q '^APP_KEY=base64:' .env; then
    echo "ERROR: 本番用.envにAPP_KEYを設定してください。起動時には生成しません。" >&2
    exit 1
  fi
  # 本番のDBマイグレーションはデプロイ時に明示的に実行する。
else
  # 開発環境ではこれまでどおり初回のAPP_KEY生成とマイグレーションを行う。
  if ! grep -q '^APP_KEY=base64:' .env; then
    php artisan key:generate --force --no-interaction
  fi
  php artisan migrate --force --no-interaction
fi

# 初期化後はPHP-FPMなど、DockerfileのCMDで指定した本来の処理を起動する。
exec "$@"
