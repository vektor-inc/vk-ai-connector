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
$vk_ai_connector_update_checker->getVcsApi()->enableReleaseAssets();
