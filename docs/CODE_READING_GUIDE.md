# Mintnote コードの読み方ガイド

このガイドは、**実際の処理がどのファイルで行われるかを追うための地図**です。
PHP / Laravel / Docker を学習するときは、最初から全ファイルを読む必要はありません。

## 1. 全体の流れ

```text
ブラウザ（Chrome）
  │ HTTPリクエスト：URL / 入力した値 / Cookie
  ▼
Nginx（docker/nginx/default.conf）
  │ PHPの処理を app コンテナへ転送
  ▼
Laravel（routes/web.php）
  │ URLとHTTPメソッドからControllerのメソッドを決める
  │ guest / auth ミドルウェアで認証を確認
  ▼
Controller（app/Http/Controllers/）
  │ 入力を検証し、データの取得・更新を指示
  ├──▶ WordData.php（単語の入力検証）
  ├──▶ Model（app/Models/）──▶ MySQL（dbコンテナ）
  │     user()->words() などが本人のデータに絞る
  ▼
Blade（resources/views/）
  │ Controllerから受け取ったデータをHTMLに表示
  │ layouts = 共通レイアウト / components = 共通フォーム
  ▼
ブラウザ（HTML + CSS + JavaScript）
```

**重要：** コード中のコメントは理解の補助です。実際の動作はLaravelが解釈するPHP・Blade・設定値で決まります。

## 2. MVCの役割

| 種類 | 代表ファイル | 何を担当しているか |
|---|---|---|
| Route | `routes/web.php` | URL・HTTPメソッドとControllerを対応付ける |
| Controller | `WordController.php` | HTTPリクエストの処理順序を決める |
| Model | `Word.php`、`User.php` | DBのテーブルとリレーションを扱う |
| View | `words/show.blade.php` | 画面のHTMLを組み立てる |
| 検証 | `app/Http/Requests/WordData.php` | 単語の入力形式・範囲・所有者を検証する |

### 例A：単語詳細画面を開く

1. ブラウザで `GET /words/3` を送る。
2. `routes/web.php` から `WordController@show` に処理が渡る。
3. `WordController.php` の `show()` が `request->user()->words()->findOrFail(3)` で**本人の単語だけ**を探す。
4. `Word`モデルを通じてDBを参照する。なければ404を返す。
5. `resources/views/words/show.blade.php` に単語と分野・単元を渡す。
6. `layouts/app.blade.php` と組み合わせてHTMLをブラウザに返す。

### 例B：単語を保存する

1. `words/create.blade.php` のフォームが `POST /words` を送る。
2. `@csrf` がCSRFトークンをフォームに含める。
3. `routes/web.php` から `WordController@store` へ移る。
4. `WordData::validated()` が必要項目、習熟度、分野・単元の所属などを検証する。
5. `$request->user()->words()->create(...)` がログイン中のユーザーの単語として保存する。
6. 詳細画面へリダイレクトする。

## 3. 主なファイルの地図

| フォルダ・ファイル | 用途 |
|---|---|
| `app/Http/Controllers/AuthController.php` | 登録・ログイン・ログアウト |
| `app/Http/Controllers/FieldController.php` | 分野の一覧・追加・更新・削除 |
| `app/Http/Controllers/UnitController.php` | 単元の追加・更新・削除 |
| `app/Http/Controllers/WordController.php` | 単語一覧・検索・保存・表示・更新・削除 |
| `app/Http/Controllers/StudyController.php` | 復習カードに表示する単語の取得 |
| `app/Models/` | EloquentのモデルとDBの関連（リレーション） |
| `database/migrations/` | DBテーブルの列・外部キー・インデックスの定義 |
| `resources/views/layouts/` | ログイン前／後の共通HTML |
| `resources/views/components/` | 単語フォーム、分野・単元選択の共通部品 |
| `resources/views/words/` | 単語の一覧・登録・詳細画面 |
| `resources/views/fields/` | 分野・単元の管理画面 |
| `resources/views/study/` | 復習カード画面 |
| `public/assets/app.js` | 分野と単元の絞り込み、復習カードの切り替え |
| `public/assets/app.css` | 配色・レイアウト・レスポンシブ表示 |

## 4. 設定ファイルを読む際の基礎

`env('APP_NAME', 'Mintnote')` の意味：

- `APP_NAME` は `.env` などから取得する環境変数名。
- `'Mintnote'` は値がない場合の**既定値**。
- 実際の設定値は `.env` の内容やLaravelの設定キャッシュに左右される。

| ファイル | 何の設定か |
|---|---|
| `.env.example` | 公開可能な設定例（実際の秘密情報ではない） |
| `.env` | 実際の環境変数。DBパスワードやAPP_KEYを含むため公開しない |
| `config/app.php` | アプリ名、URL、言語、暗号鍵、デバッグ |
| `config/auth.php` | 認証ガードとユーザーモデル |
| `config/database.php` | MySQL / SQLiteへの接続方法 |
| `config/session.php` | セッション保存先とCookieの属性 |
| `config/hashing.php` | パスワードのハッシュ化 |
| `config/cache.php` | キャッシュ保存先 |
| `config/logging.php` | ログの出力先 |
| `config/mail.php` | メールの送信設定 |
| `config/queue.php` | キュー処理の方法 |
| `config/filesystems.php` | 公開／非公開ファイルの保存先 |
| `config/view.php` | Bladeファイルの保存先とキャッシュ |
| `bootstrap/app.php` | Laravelの起動、ルーティング・ミドルウェア登録 |
| `phpunit.xml` | 自動テストの実行範囲とDB分離設定 |

**注意：** `.env.example`のローカル用パスワードは例示用です。AWSなどへ公開する際は独立した秘密情報を使用し、`.env`はGitに追加しません。

## 5. Dockerとのつながり

- `docker-compose.yml`：`nginx`（HTTPの入口）、`app`（Laravel/PHP）、`db`（MySQL）の3コンテナのつながり。
- `Dockerfile`：PHP拡張やComposer依存パッケージを含むイメージの作成手順。
- `docker/nginx/default.conf`：静的ファイルを返す／PHPを`app:9000`へ転送する設定。
- `docker/php/entrypoint.sh`：起動時のAPP_KEY確認とマイグレーション適用。
- `mysql_data`ボリューム：MySQLデータをコンテナとは別に保持する。

Dockerfileの`COPY . .`でソースをイメージに入れるため、**Windows上のコードを変更しただけでは、実行中のコンテナには原則反映されません。** ソースを変更したときは再ビルドが必要です（バインドマウントを別途構成した場合は例外）。

## 6. testsフォルダの読み方

`tests/Feature/Functional/`：正しい操作が仕様どおり成功するか。

`tests/Feature/Security/`：不正な操作を拒否するか。攻撃・対策カテゴリごとにファイルを分けている。

`tests/TestCase.php`：共通のテスト基盤。

`phpunit.xml`：両テスト群を切り分け、SQLiteの`:memory:`を使用する設定。

```bash
# appコンテナ内で機能テストだけ実行
docker compose exec app php artisan test --testsuite=Functional

# セキュリティテストだけ実行
docker compose exec app php artisan test --testsuite=Security

# すべて実行
docker compose exec app php artisan test
```

Laravelの通常のHTTPテストだけでは、CSRFの実際の拒否動作、ブラウザのJavaScript実行、HTTPSなどの本番環境設定を完全には検証できません。

## 7. 初学者向けの追い方

1. `routes/web.php` を見て、URLとControllerの対応を知る。
2. 該当するControllerのメソッドを読む（今回、各入口にコメントを付けた）。
3. `->user()->words()` のような記述が出たら、`User.php`と`Word.php`のリレーションを見る。
4. `return view('words.index', ...)` が出たら、そのBladeファイルを見る。
5. 見た目や画面の操作が気になれば、`public/assets/app.css`と`app.js`へ進む。
6. `env()`や`config()`が出た場合だけ、該当する設定ファイルを見る。

「何が起点か → 誰が処理するか → どのデータを使うか → どの画面へ返すか」の順に読むのがおすすめです。
