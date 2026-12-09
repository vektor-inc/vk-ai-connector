<?php
/**
 * Plugin Name: VK AI Connector Core Check A
 * Description: Test concurrent activation with a separately bundled Core.
 * Version: 0.0.1
 *
 * @package vk-ai-connector
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/vendor/autoload_packages.php';
\VektorInc\AiConnectorCore\Core::init();
