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
	 * 確認用プラグインと同時に Core を起動しても登録が増えないことを確かめる。
	 *
	 * @return void
	 */
	public function test_core_is_registered_once_with_check_plugin() {
		$callback = array( \VektorInc\AiConnectorCore\Media\UploadEndpoint::class, 'vk_ai_connector_core_register_upload_route' );
		$priority = has_action( 'rest_api_init', $callback );
		$this->assertNotFalse( $priority );

		// 確認用プラグインを読み込み、Core の二度目の起動を試す.
		require_once __DIR__ . '/fixtures/plugins/vk-ai-connector-core-check-a/vk-ai-connector-core-check-a.php';
		$this->assertTrue( class_exists( '\VektorInc\AiConnectorCore\Core' ) );
		$this->assertSame( $priority, has_action( 'rest_api_init', $callback ) );
		$this->assertSame(
			1,
			count(
				array_filter(
					$GLOBALS['wp_filter']['rest_api_init']->callbacks[ $priority ],
					static function ( $entry ) use ( $callback ) {
						return $entry['function'] === $callback;
					}
				)
			)
		);
	}
}
