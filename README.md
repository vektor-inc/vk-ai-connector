# VK AI Connector

AI ツールから WordPress サイトへ接続し、投稿やメディアを扱うためのプラグインです。接続機能の本体は Composer で導入する VK AI Connector Core にあります。

## 開発環境

PHP 7.4 以上、Composer、Node.js、Docker が必要です。

```sh
composer install
npm install
npm run wp-env -- start
npm run phpunit
composer lint
```

wp-env のポートを変更する場合は `.wp-env.override.json` を使ってください。開発用環境を停止するには `npm run wp-env -- stop` を実行します。

Core は Packagist 未登録のため、Composer は公開 VCS リポジトリ `vektor-inc/vk-ai-connect` から取得します。
