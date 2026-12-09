<?php
// phpcs:ignoreFile Squiz.Commenting.FileComment.Missing
/**
 * PHPUnit の起動設定。
 *
 * @package vk-ai-connector
 */

require_once dirname( __DIR__ ) . '/vendor/autoload.php';

$vk_ai_connector_tests_dir = getenv( 'WP_TESTS_DIR' );
if ( ! $vk_ai_connector_tests_dir ) {
	$vk_ai_connector_tests_dir = '/wordpress-phpunit';
}

if ( ! getenv( 'WP_TESTS_PHPUNIT_POLYFILLS_PATH' ) && ! defined( 'WP_TESTS_PHPUNIT_POLYFILLS_PATH' ) ) {
	define( 'WP_TESTS_PHPUNIT_POLYFILLS_PATH', dirname( __DIR__ ) . '/vendor/yoast/phpunit-polyfills' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedConstantFound
}

require_once $vk_ai_connector_tests_dir . '/includes/functions.php';

/**
 * テスト対象プラグインを読み込む。
 *
 * @return void
 */
function vk_ai_connector_manually_load_plugin() {
	require dirname( __DIR__ ) . '/vk-ai-connector.php';
	require __DIR__ . '/fixtures/plugins/vk-ai-connector-core-check-a/vk-ai-connector-core-check-a.php';
}
tests_add_filter( 'muplugins_loaded', 'vk_ai_connector_manually_load_plugin' );

require $vk_ai_connector_tests_dir . '/includes/bootstrap.php';
