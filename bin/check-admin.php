<?php
/**
 * 配布版の管理画面を検査するテスト用スクリプト。
 *
 * @package vk-ai-connector
 */
// phpcs:ignoreFile -- WP-CLI 専用の検査コード。
error_reporting( E_ALL );
set_error_handler(
	static function ( $severity, $message ) {
		if ( ! ( error_reporting() & $severity ) ) {
			return false;
		}
		throw new ErrorException( $message, 0, $severity );
	}
);
wp_set_current_user( 1 );
do_action( 'admin_init' );
do_action( 'admin_menu' );
$slug = \VektorInc\AiConnectorCore\OAuth\OauthConnectionsPage::vk_ai_connector_core_get_connections_page_slug();
global $submenu;
foreach ( $submenu['options-general.php'] ?? array() as $item ) {
	if ( $item[2] === $slug ) {
		ob_start();
		\VektorInc\AiConnectorCore\OAuth\OauthConnectionsPage::vk_ai_connector_core_render_connections_page();
		$output = ob_get_clean();
		if ( strpos( $output, 'AI Connector' ) === false ) {
			throw new RuntimeException( '管理画面の出力がありません' );
		}
		echo "Admin page rendered\n";
		return;
	}
}
throw new RuntimeException( '管理画面が登録されていません' );
