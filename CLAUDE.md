# VK AI Connector 開発ルール

このリポジトリは単体プラグインです。接続処理は Composer 依存の VK AI Connector Core に置き、`vk-ai-connector.php` は Autoloader・更新確認設定・プラグイン一覧の設定リンクの読み込み、および `Core::init()` の呼び出しに限ります。

開発コマンドは README.md を参照してください。WordPress Coding Standards に従い、テストは wp-env の `tests-cli` で実行します。ポートは `.wp-env.override.json` に設定します。

実験段階のため、changelog（readme.txt / CHANGELOG.md）は書きません。
