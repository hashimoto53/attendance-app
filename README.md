# 勤怠管理アプリ

一般ユーザーの打刻・勤怠確認と、管理者による勤怠管理を行う Laravel アプリケーションです。

## 動作環境・使用技術

- PHP 8.2
- Laravel 10.x
- MySQL 8.4
- Laravel Sail（Docker）
- Mailpit
- phpMyAdmin

Docker が起動していることを前提に、以降のコマンドはプロジェクト直下で実行します。

## 開発環境の構築手順

1. 環境ファイルを用意します。

```bash
cp .env.example .env
```

2. Sail を含めて依存パッケージをインストールします。

```bash
docker run --rm \
  -u "$(id -u):$(id -g)" \
  -v "$(pwd):/var/www/html" \
  -w /var/www/html \
  laravelsail/php82-composer:latest \
  composer install
```

3. コンテナを起動します。

```bash
./vendor/bin/sail up -d
```

4. アプリケーションキーを生成します。

```bash
./vendor/bin/sail artisan key:generate
```

5. データベースを作り直し、テスト用データを投入します。

```bash
./vendor/bin/sail artisan migrate:fresh --seed
```

6. フロントエンドの依存パッケージを入れ、開発サーバーを起動します。`npm run dev` は起動したままにします。

```bash
./vendor/bin/sail npm install
./vendor/bin/sail npm run dev
```

新規会員登録をした一般ユーザーは、メール認証が終わるまで `/verify-email` に誘導されます。認証メールは Mailpit で確認できます。シーダーで作るユーザーは認証済みです。

## テスト用ログインアカウント

パスワードはいずれも `password` です。

| 区分 | メールアドレス | パスワード |
| --- | --- | --- |
| 一般ユーザー1 | user1@example.com | password |
| 一般ユーザー2 | user2@example.com | password |
| 管理者ユーザー | user3@example.com | password |

- 一般ユーザー（user1 / user2）でログインすると、勤怠打刻画面（`/attendance`）に遷移します。
- 管理者（user3）でログインすると、勤怠一覧（`/admin/attendance/list`）に遷移します。

## アクセスURL

- Webアプリ: http://localhost
- phpMyAdmin: http://localhost:8080
- Mailpit: http://localhost:8025

## テスト実行コマンド

Sail を起動した状態で実行します。PHPUnit は `testing` データベースを使います。このデータベースは、Sail の MySQL を初めて起動したときに作成されます。

```bash
./vendor/bin/sail artisan test
```

## 主要機能

### 一般機能

- 出退勤と休憩の打刻
- 勤怠一覧と勤怠詳細の確認
- 勤怠の修正申請
- マイ勤怠レポート（過去6ヶ月の集計）

### 管理者機能

- 日次の勤怠一覧
- 全スタッフの管理と月次勤怠の確認
- 修正申請の承認
- 勤怠の直接修正

### 公開API

ベースパスは `/api/v1/attendance-records` です。取得は認証不要、登録・更新・削除は Sanctum の Bearer トークンが必要です。

- `GET /api/v1/attendance-records`
- `GET /api/v1/attendance-records/{attendanceRecord}`
- `POST /api/v1/attendance-records`
- `PUT /api/v1/attendance-records/{attendanceRecord}`
- `DELETE /api/v1/attendance-records/{attendanceRecord}`
