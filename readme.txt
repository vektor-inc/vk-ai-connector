=== VK AI Connector ===
Contributors: vektorinc
Tags: ai, connector
Requires at least: 6.9
Tested up to: 6.9
Requires PHP: 7.4
Stable tag: 0.10.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

== Description ==

AI ツールから WordPress サイトへ接続し、投稿やメディアを扱うためのプラグインです。

== Credits ==

This plugin bundles the following third-party libraries.

* Jetpack Autoloader - https://github.com/Automattic/jetpack-autoloader - by Automattic - GPL-2.0-or-later
* WordPress MCP Adapter - https://github.com/WordPress/mcp-adapter - by WordPress AI Team - GPL-2.0-or-later
* PHP MCP Schema - https://github.com/WordPress/php-mcp-schema - by WordPress - GPL-2.0-or-later
* MCP OAuth - https://github.com/wp-media/mcp-oauth - by WP Media - GPL-2.0-or-later (the bundled LICENSE file is the GNU GPL version 3)
* Apply Filters Typed - https://github.com/wp-media/apply-filters-typed - by WP Media - GPL-3.0-or-later
* Plugin Update Checker - https://github.com/YahnisElsts/plugin-update-checker - Copyright (c) 2023 Jānis Elsts - MIT License
* Parsedown (bundled in Plugin Update Checker) - https://github.com/erusev/parsedown - Copyright (c) Emanuil Rusev - MIT License
* WordPress Plugin Readme Parser (modified copy bundled in Plugin Update Checker) - https://github.com/markjaquith/WordPress-Plugin-Readme-Parser - by Mark Jaquith
* Composer autoloader - https://github.com/composer/composer - Copyright (c) Nils Adermann, Jordi Boggiano - MIT License

== Changelog ==

= 0.10.2 =
* [ 仕様変更 ] AI Connector Core を 0.11.1 から 0.11.2 に更新し、AI をつないでいないユーザーのプロフィールとユーザー編集画面には「AI との接続」と「AI に任せる操作」の欄を表示しないように変更

= 0.10.1 =
* [ 仕様変更 ] AI Connector Core を 0.11.0 から 0.11.1 に更新し、AI をつなぐ許可画面の説明を見出しと箇条書きに分けて表示するように変更

= 0.10.0 =
* [ 機能追加 ] AI Connector Core を 0.8.1 から 0.11.0 に更新し、AI がウィジェットエリアの確認・編集と、パターンの一覧・読み取り・書き換えをできる機能を追加
* [ 機能追加 ] AI Connector Core を 0.8.1 から 0.11.0 に更新し、AI がサイト内の画像を検索できる機能と、AI が生成した画像に印を付けてメディア画面で絞り込める機能を追加
* [ 機能追加 ] AI Connector Core を 0.8.1 から 0.11.0 に更新し、接続ごとにメモを付ける機能と、ログイン情報が届かないサイトで対処方法を案内する警告を追加
* [ 仕様変更 ] AI Connector Core を 0.8.1 から 0.11.0 に更新し、「つないである AI」の一覧を画面幅1080px以下でカード表示にし、接続画面の手順の表記を変更
* [ 仕様変更 ] AI Connector Core を 0.8.1 から 0.11.0 に更新し、操作を選んで任せているユーザーの AI も下書きを含むパターンを常に読めるように変更（ウィジェットとパターンの書き換えは、操作の選択でオンにする必要があります）

= 0.9.1 =
* [ 仕様変更 ] AI Connector Core を 0.8.0 から 0.8.1 に更新し、接続画面の ChatGPT・Claude の見出しと診断の案内をウェブ版・アプリ共通と分かる表記に変更

= 0.9.0 =
* [ 機能追加 ] AI Connector Core を 0.7.0 から 0.8.0 に更新し、まだ AI につながっていない人に、ダッシュボードとプラグイン一覧で接続を促すお知らせを出し、「今は接続しない」で消せる機能を追加
* [ 仕様変更 ] AI Connector Core を 0.7.0 から 0.8.0 に更新し、接続画面の並び順を ChatGPT のアプリ・Claude のアプリが先になるよう変更し、両方にアドレスの欄を追加、手順に小見出し「接続方法」を追加
* [ その他 ] 同梱しているサードパーティライブラリのクレジットを readme.txt に追記

= 0.8.0 =
* [ 機能追加 ] ダッシュボードの更新画面に、プラグインのアイコンを表示するように対応

= 0.7.0 =
* [ 機能追加 ] AI Connector Core を 0.6.0 から 0.7.0 に更新し、AI からサイトエディターのテンプレート・テンプレートパーツ・ナビゲーションを取得・更新できる機能を追加

= 0.6.0 =
* [ 機能追加 ] AI Connector Core を 0.4.0 から 0.6.0 に更新し、「AI に任せる操作」の「すべて選択」「すべて解除」ボタンと、AI に渡す画像をリンク先のページで入れられる機能を追加

= 0.5.0 =
* [ 機能追加 ] AI Connector Core を 0.3.0 から 0.4.0 に更新し、AI からカテゴリー・タグ・カスタムタクソノミーの項目を作成・編集・削除できるように対応
* [ 仕様変更 ] 設定メニューの名前を「AI Connector」から「VK AI Connector」に変更

= 0.4.0 =
* [ 機能追加 ] AI Connector Core を 0.3.0 に更新し、ChatGPT のアプリからもつなげるように対応

= 0.3.0 =
* [ 機能追加 ] プラグイン一覧に設定画面へのリンクを追加（設定を管理できるユーザーのみ表示）
