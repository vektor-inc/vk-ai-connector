<?php
/**
 * プラグイン起動と同時有効化を検査する。
 *
 * @package vk-ai-connector
 */

/**
 * プラグイン起動のテスト。
 */
class VkAiConnectorPluginBootstrapTest extends WP_UnitTestCase {
	/**
	 * Core の起動で代表的なフックが登録されることを確かめる。
	 *
	 * @return void
	 */
	public function test_plugin_initializes_core() {
		$this->assertTrue( class_exists( '\VektorInc\AiConnectorCore\Core' ) );
		$this->assertNotFalse( has_action( 'wp_abilities_api_init' ) );
		$this->assertNotFalse( has_action( 'rest_api_init', array( \VektorInc\AiConnectorCore\Media\UploadEndpoint::class, 'vk_ai_connector_core_register_upload_route' ) ) );
	}

	/**
	 * 二つのプラグインを読み込んでも窓口と管理画面が一つであることを確かめる。
	 *
	 * @return void
	 */
	public function test_core_is_registered_once_with_check_plugin() {
		// REST サーバーを新規生成して MCP の登録結果を調べる.
		$GLOBALS['wp_rest_server'] = null;
		$routes                    = rest_get_server()->get_routes();
		$this->assertArrayHasKey( '/mcp/mcp-adapter-default-server', $routes );
		$this->assertCount( 1, $routes['/mcp/mcp-adapter-default-server'] );

		// 管理者としてメニューを構築し、設定画面の数を調べる.
		$admin = self::factory()->user->create( array( 'role' => 'administrator' ) );
		wp_set_current_user( $admin );
		do_action( 'admin_menu' );
		$slug = \VektorInc\AiConnectorCore\OAuth\OauthConnectionsPage::vk_ai_connector_core_get_connections_page_slug();
		$menu = isset( $GLOBALS['submenu']['options-general.php'] ) ? $GLOBALS['submenu']['options-general.php'] : array();
		$this->assertCount(
			1,
			array_filter(
				$menu,
				static function ( $item ) use ( $slug ) {
					return $slug === $item[2];
				}
			)
		);
	}

	/**
	 * Core の二度目の起動がフックを再登録しないことを確かめる。
	 *
	 * @return void
	 */
	public function test_init_does_not_register_hooks_twice() {
		$callback = array( \VektorInc\AiConnectorCore\Media\UploadEndpoint::class, 'vk_ai_connector_core_register_upload_route' );
		$priority = has_action( 'rest_api_init', $callback );
		$this->assertNotFalse( $priority );

		// 同一コールバックは上書きされるため、一時的に外してガードを検証する.
		remove_action( 'rest_api_init', $callback, $priority );
		try {
			\VektorInc\AiConnectorCore\Core::init();
			$this->assertFalse( has_action( 'rest_api_init', $callback ) );
		} finally {
			add_action( 'rest_api_init', $callback, $priority );
		}
	}
}
