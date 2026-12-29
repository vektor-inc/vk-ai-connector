<?php
/**
 * Plugin Name:       VK AI Connector
 * Plugin URI:        https://github.com/vektor-inc/vk-ai-connector
 * Description:       Connect AI tools such as Claude and Codex to your WordPress site so they can edit posts and media.
 * Version:           0.10.1
 * Requires at least: 6.9
 * Requires PHP:      7.4
 * Author:            Vektor,Inc.
 * License:           GPL v2 or later
 * Text Domain:       vk-ai-connector
 * Domain Path:       /languages
 *
 * @package vk-ai-connector
 */

defined( 'ABSPATH' ) || exit;

if ( is_readable( __DIR__ . '/vendor/autoload_packages.php' ) ) {
	require_once __DIR__ . '/vendor/autoload_packages.php';
	\VektorInc\AiConnectorCore\Core::init();
	require_once __DIR__ . '/inc/plugin-action-links.php';
	require_once __DIR__ . '/inc/update-checker.php';
}
