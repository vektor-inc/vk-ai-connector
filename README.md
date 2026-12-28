# VK AI Connector

https://www.vektor-inc.co.jp/service/wordpress-plugins/vk-ai-connector/

AI ツールから WordPress サイトへ接続し、投稿やメディアを扱うためのプラグインです。接続機能の本体は Composer で導入する VK AI Connector Core にあります。

## 機能を追加したい開発者向け

このプラグインを有効にしたサイトでは、別のプラグインから AI 向けの道具（カスタムフィールドの読み書きなど）を追加できます。接続部分を作る必要はありません。手順とサンプルは Core の README を参照してください。

https://github.com/vektor-inc/vk-ai-connector-core#自分の道具を追加する他プラグインの開発者向け

## 開発環境

PHP 7.4 以上、Composer、Node.js 22.13 以上、Docker が必要です。

```sh
npm install
npm run start
npm run phpunit
composer lint
npm run dist
./bin/smoke-test-dist.sh dist/vk-ai-connector.zip 9604 9605
```

wp-env のポートを変更する場合は `.wp-env.override.json` を使ってください。開発用環境を停止するには `npm run wp-env -- stop` を実行します。

Core（`vektor-inc/vk-ai-connector-core`）は、Composer が Packagist から取得します。
