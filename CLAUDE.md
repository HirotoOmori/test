# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## 概要

PHP 8.3 + nginx + MySQL 8.0 を使用した Laravel 12 プロジェクト用 Docker 環境です。
Udemy のフルスタックエンジニア講座の学習用リポジトリです。

- `src/` - Laravel 12 プロジェクト本体（コンテナ内では `/data` にマウント）
- `infra/` - Docker 設定（php, nginx, mysql）

## Docker 環境の起動

```bash
# 環境変数の準備（初回）
cp .env.example .env

# 開発環境の起動
docker-compose up -d

# 本番環境（外部DBを使用、ローカルMySQLなし）
docker-compose -f docker-compose.yml -f docker-compose.prod.yml up -d

# 停止
docker-compose down

# 完全削除（DBデータも削除）
docker-compose down -v
```

## よく使うコマンド（コンテナ内で実行）

```bash
# PHPコンテナに入る
docker-compose exec app bash

# Composer
docker-compose exec app composer install

# Artisan
docker-compose exec app php artisan migrate
docker-compose exec app php artisan key:generate

# テスト実行
docker-compose exec app php artisan test

# 単一テストファイルの実行
docker-compose exec app php artisan test tests/Feature/ExampleTest.php

# コードフォーマット（Laravel Pint）
docker-compose exec app ./vendor/bin/pint

# ログ監視
docker-compose logs -f
```

## 初期セットアップ（srcディレクトリ内で）

```bash
docker-compose exec app composer run setup
```

これにより `composer install`, `.env`コピー, `key:generate`, `migrate`, `npm install`, `npm run build` が順に実行されます。

## アクセス先

- アプリケーション: http://localhost
- MySQL: localhost:3306

## Tailwind CSS v4 使用時の注意

Docker コンテナ外から Vite の HMR にアクセスするため、`src/vite.config.js` の `server` 設定に以下が必要です：

```js
server: {
  host: "0.0.0.0",
  port: 5173,
  strictPort: true,
  hmr: { host: "localhost", port: 5173 },
}
```

## 本番環境について

`docker-compose.prod.yml` は Aurora MySQL などの外部 DB を前提としており、ローカルの `db` サービスを使用しません。
DB 接続情報は `.env` の `DB_HOST`, `DB_PORT` で外部向けに設定してください。
