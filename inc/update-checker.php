<?php
/**
 * GitHub Release からプラグインの更新を確認する。
 *
 * @package vk-ai-connector
 */

defined( 'ABSPATH' ) || exit;

// 配布 ZIP を更新パッケージとして使う.
$vk_ai_connector_update_checker = \YahnisElsts\PluginUpdateChecker\v5\PucFactory::buildUpdateChecker(
	'https://github.com/vektor-inc/vk-ai-connector/',
	dirname( __DIR__ ) . '/vk-ai-connector.php',
	'vk-ai-connector'
);
$vk_ai_connector_update_checker->setBranch( 'main' );
$vk_ai_connector_vcs_api = $vk_ai_connector_update_checker->getVcsApi();
$vk_ai_connector_vcs_api->enableReleaseAssets( '/\Avk-ai-connector\.zip\z/', $vk_ai_connector_vcs_api::REQUIRE_RELEASE_ASSETS );
// 配布 ZIP がない場合はソース ZIP への更新を提示しない.
add_filter(
	$vk_ai_connector_update_checker->getUniqueName( 'vcs_update_detection_strategies' ),
	static function ( $strategies ) {
		return array_intersect_key( $strategies, array( 'latest_release' => true ) );
	}
);
