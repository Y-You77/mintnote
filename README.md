# Mintnote — ことばの学習ノート

Laravel MVC / MySQL / Nginx / Docker Compose で動作する単語帳アプリです。

**設計した内容**: 単語を先に登録し、意味は後から書き足せる。分野 → 単元の二段階分類、習熟度3段階、検索・絞り込み、カード復習、ログイン／ユーザー別データ管理に対応。

**検証状況**: PHPの構文チェックとZIP整合性チェックは実施済みです。このファイルの作成環境ではDockerエンジンとパッケージ取得用ネットワークが使えないため、Docker起動・ブラウザからの結合テストは未実施です。初回起動時にPHPの依存パッケージをダウンロードします。

## 1. 準備

- Windowsの場合 Docker Desktop を起動（WSL2モードを推奨）。
- 初回のDockerビルドにはインターネット接続が必要。
- `mintnote` フォルダを `C:\Docker\mintnote` のような場所へ解凍。
- **Focusboardとは別のフォルダにしてください。** 本アプリは `localhost:8081` を使い、Focusboardの`8080`と衝突しません。

## 2. 起動（PowerShell）

```powershell
cd C:\Docker\mintnote
Copy-Item .env.example .env
docker compose config
docker compose up -d --build
docker compose ps
```

`http://localhost:8081` を開き、「新規登録」からユーザーを作成してください。初回のビルドは数分かかることがあります。

**すでに.envがある場合は、上書きしないでください。** `.env` の `APP_KEY` は初回起動時に自動生成され、以後は保持されます。

## 3. 使い方

1. 「新しい単語」またはライブラリ右のクイック登録から、まずは単語だけ入力する。
2. 詳細ページで後から意味・例文・メモを追加する。
3. 「分野・単元」で「ネットワーク → OSPF」「セキュリティ → 暗号」などを作る。
4. 単語の編集ページで分野・単元を選ぶ。
5. 習熟度を「まだ知らない / 学習中 / 理解できた」で管理する。
6. 「復習カード」で単語を見てから意味を表示し、必要に応じて習熟度を変更する。
7. 一覧で検索、分野・単元・習熟度・意味未入力の絞り込みを使う。

## 4. 構成

```
mintnote/
├── app/
│   ├── Http/Controllers/   AuthController, WordController, FieldController, UnitController, StudyController
│   ├── Http/Requests/      WordData.php（バリデーション）
│   └── Models/             User, Word, Field, Unit
├── database/migrations/    users, fields / units, words
├── resources/views/       Bladeレイアウト・画面
├── public/assets/          CSS・JavaScript（ビルド不要）
├── routes/web.php          画面のルーティング
├── tests/Feature/          機能テスト
├── Dockerfile              PHP-FPMとNginxのイメージ
├── docker-compose.yml      app / nginx / db
└── .env.example            環境変数のひな形
```

## 5. よく使うコマンド

```powershell
# コンテナの状態
 docker compose ps

# エラーログ
 docker compose logs --tail=100 app
 docker compose logs --tail=100 nginx

# Laravelのルーティング一覧
 docker compose exec app php artisan route:list

# DBマイグレーション状態
 docker compose exec app php artisan migrate:status

# 自動テスト（MySQLとは別のSQLiteメモリDBを使用）
 docker compose exec app php artisan test

# 停止。データは残る
 docker compose down

# PHPコードを編集したあと再ビルド
 docker compose up -d --build
```

**注意**: `docker compose down -v` はDBの永続ボリュームを削除します。登録した単語が消えるため通常は実行しないでください。

## 6. セキュリティと学習用の注意

- アカウントごとにデータを分離。単語・分野・単元の参照はユーザーのリレーションを経由して行います。
- CSRFトークン、入力値の検証、認証ミドルウェア、Laravelのハッシュ化を使用しています。
- 分野・単元のIDを指定する際、ログインユーザーの所有物か確認します。
- Nginxは `127.0.0.1:8081` のみにバインド。MySQLはホスト側にポートを公開しません。
- デフォルトの `.env` はローカル開発用です。`APP_DEBUG=true`、HTTP、開発用DBパスワードなので**そのまま本番公開しないでください**。
- パスワード再設定、メール通知、2FA、監査ログは搭載していません。
- テスト実行前に自分の環境で安全性と動作を検証してください。

## 7. 技術メモ

- Word (`words`) は `user_id`, `field_id`, `unit_id`, `term`, `meaning` (nullable), `example`, `memo`, `mastery` を保持します。
- mastery は 1=まだ知らない / 2=学習中 / 3=理解できた。
- 分野削除時も単語は削除されず、分類の参照が `NULL` になります。
- 詳細フォームでの分類連動はJSで表示制御。**サーバー側でも一致を検証**します。
- デザインは、明るいミント・水色を中心としたノート型。フロントエンドの外部CDNは不要です。

## 8. コードを学習・追跡するためのガイド

[docs/CODE_READING_GUIDE.md](docs/CODE_READING_GUIDE.md) を参照してください。
URLからController、Model、Blade、Docker設定まで、どのファイルを順に読むべきかを整理しています。

`tests/Feature/Functional/` は正常な操作、`tests/Feature/Security/` は不正操作への対策を検証するテストです。
