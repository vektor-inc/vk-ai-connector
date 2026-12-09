<?php
/**
 * プラグイン一覧の設定リンクを検査する。
 *
 * @package vk-ai-connector
 */

/**
 * 設定リンクの権限と表示内容のテスト。
 */
class VkAiConnectorPluginActionLinksTest extends WP_UnitTestCase {
	/**
	 * ユーザーの権限に応じた操作リンクを確かめる。
	 *
	 * @return void
	 */
	public function test_vk_ai_connector_plugin_action_links() {
		$original_user = get_current_user_id();
		$links         = array( 'deactivate' => '<a href="#">無効化</a>' );
		$filter        = 'plugin_action_links_' . plugin_basename( dirname( __DIR__ ) . '/vk-ai-connector.php' );
		$cases         = array(
			'administrator' => true,
			'editor'        => false,
		);

		try {
			// 実際のプラグイン用フィルターを各権限で実行する.
			foreach ( $cases as $role => $has_settings_link ) {
				wp_set_current_user( self::factory()->user->create( array( 'role' => $role ) ) );
				$expected = $has_settings_link ? array_merge(
					array( '<a href="' . esc_url( \VektorInc\AiConnectorCore\Core::get_connections_url() ) . '">' . esc_html( __( 'Settings', 'vk-ai-connector' ) ) . '</a>' ),
					$links
				) : $links;
				$this->assertSame( $expected, apply_filters( $filter, $links ), $role );
			}
		} finally {
			wp_set_current_user( $original_user );
		}
	}
}
