# アプリケーション名
BookShelf（書籍管理アプリ）

## 概要
Laravel 10 / MySQL / Docker / Laravel Sail を使用した書籍管理Webアプリケーションです。
書籍の登録・編集・削除、レビュー、ジャンル、お気に入り、レビューへのいいねなどを扱います。
応用機能としてランキング、公開API、読書計画、読書レポート、リマインダー通知を予定しています。

**現在は設計レビュー中です。以下の機能や設計は実装予定・暫定案を含みます。**

## 画面遷移図

PMレビュー中です。確定後、レビュー済みの画面遷移図を掲載します。

## 環境構築

BookShelfはLaravel 10.x、Docker / Laravel Sail、MySQLを使用します。以下は**プロジェクトの新規作成時の手順**です。GitHubから取得する場合は、既存のソースをクローンして依存関係をインストールするため、`composer create-project`は実行しません。

> **環境に関する注意**：初期構築資料では`laravelsail/php82-composer:latest`を使用していますが、現在のBookShelfのSail内では**PHP 8.5.13 / Laravel 10.50.5**を確認済みです。`php82`用イメージはPHP 8.5環境を再現するものではありません。下記の初期構築コマンドは資料に基づく記録として掲載し、再現用のイメージと互換性は別途確認します。

### 1. Laravelプロジェクトの作成（Laravel 10.x）

`curl -s "https://laravel.build/..."`ではバージョンが固定されないため、Laravel 10系を明示して作成します。

```bash
docker run --rm \
  -u "$(id -u):$(id -g)" \
  -v "$(pwd):/var/www/html" \
  -w /var/www/html \
  -e COMPOSER_CACHE_DIR=/tmp/composer_cache \
  laravelsail/php82-composer:latest \
  composer create-project 'laravel/laravel:^10.0' bookshelf-app
```

※上記は初期構築資料のコマンドです。PHP 8.5を再現するための手順としては未検証です。

### 2. Laravel Sailのインストール

```bash
cd bookshelf-app

docker run --rm \
  -u "$(id -u):$(id -g)" \
  -v "$(pwd):/var/www/html" \
  -w /var/www/html \
  -e COMPOSER_CACHE_DIR=/tmp/composer_cache \
  laravelsail/php82-composer:latest \
  composer require laravel/sail --dev

docker run --rm \
  -u "$(id -u):$(id -g)" \
  -v "$(pwd):/var/www/html" \
  -w /var/www/html \
  -e COMPOSER_CACHE_DIR=/tmp/composer_cache \
  laravelsail/php82-composer:latest \
  php artisan sail:install --with=mysql
```

※初期構築資料に基づくコマンドです。現在のリポジトリでSailが導入済みなら再実行は不要です。

Apple Silicon環境でMySQLイメージのアーキテクチャエラーが発生する場合は、使用するイメージの対応状況を確認し、必要に応じて`compose.yaml`のMySQLサービスの`platform`設定を検討します。

### 3. `.env`ファイルの設定

```env
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=sail
DB_PASSWORD=password
```

上記は**開発用の設定例**です。実際の`compose.yaml`・`.env`の設定に合わせます。Sail内からMySQLに接続する際の`DB_HOST`はサービス名`mysql`を指定します。`.env`はGitHubへ登録しません。

### 4. フロントエンドのセットアップ（Vite / Tailwind CSS）

Sailを起動してから実行します。

```bash
./vendor/bin/sail up -d
./vendor/bin/sail npm install
./vendor/bin/sail npm install alpinejs
./vendor/bin/sail npm install -D 'tailwindcss@^3.4.0' @tailwindcss/forms postcss autoprefixer
./vendor/bin/sail npx tailwindcss init -p
```

`tailwind.config.js`の設定例：

```js
import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },
    plugins: [forms],
};
```

提供リポジトリの**Basicブランチ**から`resources`を取得し、プロジェクトの`resources`を差し替えます。差し替え前に変更ファイルを退避し、提供版と差分を確認してください。

```bash
./vendor/bin/sail npm run dev
```

開発中はVite開発サーバーを起動した状態にします。

### 5. phpMyAdminの追加

`compose.yaml`の`services:`内に、MySQLと同じ階層で以下を追加します。

```yaml
  phpmyadmin:
    image: 'phpmyadmin:latest'
    ports:
      - '${FORWARD_PHPMYADMIN_PORT:-8080}:80'
    environment:
      PMA_HOST: mysql
      PMA_USER: '${DB_USERNAME}'
      PMA_PASSWORD: '${DB_PASSWORD}'
    networks:
      - sail
    depends_on:
      - mysql
```

設定反映後、Sailを起動し、ポート設定が既定のままであれば`http://localhost:8080`からアクセスします。

### 6. Sailの起動とエイリアス設定

```bash
./vendor/bin/sail up -d
```

エイリアスは任意です。**Bash環境なら`~/.bashrc`、Zsh環境なら`~/.zshrc`**に設定します。

```bash
# Bashの場合
printf "%s\n" "alias sail='bash vendor/bin/sail'" >> ~/.bashrc
source ~/.bashrc
```

以降はプロジェクトのルートで`sail`を使えます。エイリアスを設定しない場合は`./vendor/bin/sail`を使用します。

### 7. アプリケーションキーの生成

```bash
./vendor/bin/sail artisan key:generate
```

### 8. データベースのマイグレーションと初期データ投入

```bash
./vendor/bin/sail artisan migrate --seed
```

※Seederが未整備の場合、サンプルデータは投入されません。**PMレビュー中のDB設計を確定してからBookShelf独自テーブルのマイグレーションを適用**します。

既存のテーブル・データをすべて削除して再構築する場合のみ、内容を確認してから以下を使用します。

```bash
./vendor/bin/sail artisan migrate:fresh --seed
```

**日本語化（基本機能）**：`config/app.php`の`locale`を`ja`に設定し、`lang/ja/`に必要な翻訳ファイルを手動配置します。提供手順の方針に従い、`laravel-lang/*`系パッケージは使用しません。

### 9. 応用機能用BladeテンプレートとDB設計の更新

基本機能の実装完了後、`coachtech-prepared-file/Preparedblade-mockcase-BookShelf`の**Advancedブランチ**から`resources`を取得し、差分を確認して反映します。

応用機能用のDB設計変更は、シート11・12およびPMの確定回答を参照して適用します。`migrate:fresh --seed`を使う場合は、既存データが消える点に注意してください。

### 10. 起動・終了

```bash
# 起動
./vendor/bin/sail up -d

# 終了
./vendor/bin/sail down
```

### GitHubからクローンする場合（別環境での再現手順）

既存リポジトリを利用する場合、上記の「Laravelプロジェクトの新規作成」は行いません。以下は簡易的な流れです。Composer実行環境はPHP 8.5への適合を確認して使用してください。

```bash
git clone <BookShelfのGitHubリポジトリURL>
cd bookshelf-app
cp .env.example .env
composer install
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate --seed
```

※実際のクローンからの再現手順は、完成後に別環境で検証して更新します。

## テストユーザー

Seeder作成後、動作確認用の**ダミーアカウント**を記載します。現時点では未作成です。

## 認可

以下は設計方針の確認中です。
- 書籍の編集・削除：書籍作成者本人のみとする案
- レビューの編集・削除：レビュー投稿者本人のみとする案
- ジャンル管理：ログイン済みユーザーによる操作を許可する案

PM回答後に確定します。

## 公開API

応用機能として実装予定です。ベースURL、エンドポイント、認証条件は仕様確定・実装後に記載します。

## ER図

以下は**PMレビュー中の暫定ER図**です。外部キーの削除ルールや重複登録制約などは未確定です。

```mermaid
erDiagram
  users ||--o{ books : creates
  users ||--o{ reviews : writes
  books ||--o{ reviews : receives
  books ||--o{ book_genre : has
  genres ||--o{ book_genre : categorizes
  users ||--o{ favorites : registers
  books ||--o{ favorites : favorited
  users ||--o{ review_likes : likes
  reviews ||--o{ review_likes : receives
  users ||--o{ reading_plans : creates
  books ||--o{ reading_plans : planned

  users {
    bigint id PK
    varchar name
    varchar email UK
    timestamp email_verified_at
    varchar password
    varchar remember_token
    timestamp created_at
    timestamp updated_at
  }
  books {
    bigint id PK
    bigint user_id FK
    varchar title
    varchar author
    varchar isbn UK
    date published_date
    text description
    varchar image_url
    timestamp created_at
    timestamp updated_at
  }
  genres {
    bigint id PK
    varchar name UK
    timestamp created_at
    timestamp updated_at
  }
  book_genre {
    bigint book_id PK,FK
    bigint genre_id PK,FK
  }
  reviews {
    bigint id PK
    bigint user_id FK
    bigint book_id FK
    tinyint rating
    text comment
    timestamp created_at
    timestamp updated_at
  }
  favorites {
    bigint user_id PK,FK
    bigint book_id PK,FK
    timestamp created_at
    timestamp updated_at
  }
  review_likes {
    bigint user_id PK,FK
    bigint review_id PK,FK
    timestamp created_at
    timestamp updated_at
  }
  reading_plans {
    bigint id PK
    bigint user_id FK
    bigint book_id FK
    date target_date
    varchar status
    timestamp completed_at
    timestamp created_at
    timestamp updated_at
  }
```

## URL

- アプリ開発環境：`http://localhost`（設定に応じて変更）
- その他のURL（ログイン・API・Mailpitなど）：設定・実装確認後に追記

## 使用技術（実行環境）

- Laravel 10.50.5（確認済み）
- PHP 8.5.13（Sail内で確認済み）
- MySQL（接続確認済み、バージョン未確認）
- Docker / Laravel Sail
- Blade（提供テンプレートをもとに設計中）
- Fortify / Sanctum（利用予定、導入状況は要確認）
- Vite / PHPUnit（利用状況・テスト実行結果は今後確認）

## テスト

### PHPUnit

```bash
./vendor/bin/sail artisan test
```

結果：未実施（実装後に記載）

### カバレッジ

```bash
./vendor/bin/sail artisan test --coverage
```

- 基本テスト目標：60%
- 応用テスト目標：80%
- 実測結果：未測定

### 主な対象（予定）

- 認証・認可
- 書籍・レビュー・ジャンル管理
- お気に入り・レビューいいね
- 読書計画・ランキング・読書レポート
- 公開API

## 開発状況

- [x] 開発環境の基本確認（PHP、Laravel、Sail、DB接続）
- [x] 画面遷移図・テーブル仕様書・ER図の設計案作成
- [x] PMへのレビュー依頼
- [ ] PM回答の反映と設計確定
- [ ] 基本機能・応用機能の実装
- [ ] テストとカバレッジ計測
- [ ] READMEの最終更新と環境構築手順の再現確認
