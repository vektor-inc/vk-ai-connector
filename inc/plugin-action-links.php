<?php
/**
 * プラグイン一覧の設定リンク。
 *
 * @package vk-ai-connector
 */

defined( 'ABSPATH' ) || exit;

/**
 * 設定を管理できるユーザーに設定リンクを追加する。
 *
 * @param string[] $links プラグインの操作リンク.
 * @return string[] 設定リンクを先頭に追加した操作リンク。
 */
function vk_ai_connector_plugin_action_links( $links ) {
	if ( ! current_user_can( 'manage_options' ) ) {
		return $links;
	}

	// 設定リンクを既存の操作リンクより前に配置する.
	array_unshift(
		$links,
		'<a href="' . esc_url( \VektorInc\AiConnectorCore\Core::get_connections_url() ) . '">' . esc_html( __( 'Settings', 'vk-ai-connector' ) ) . '</a>'
	);

	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( dirname( __DIR__ ) . '/vk-ai-connector.php' ), 'vk_ai_connector_plugin_action_links' );
