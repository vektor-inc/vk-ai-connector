<?php
/**
 * Plugin Name: VK AI Connector Core Check A
 * Description: 同梱 Core の同時有効化を確認する。
 * Version: 0.0.1
 *
 * @package vk-ai-connector
 */

// 確認用プラグインが自身の依存を読み込み、同じ Core を起動する.
foreach ( glob( WP_PLUGIN_DIR . '/*/vendor/autoload_packages.php' ) as $vk_ai_connector_check_autoload ) {
	if ( ! class_exists( '\\VektorInc\\AiConnectorCore\\Core', false ) ) {
		require_once $vk_ai_connector_check_autoload;
	}
}
if ( class_exists( '\\VektorInc\\AiConnectorCore\\Core' ) ) {
	\VektorInc\AiConnectorCore\Core::init();
}
