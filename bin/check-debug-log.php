<?php
/**
 * WordPress のデバッグログを検査する。
 *
 * @package vk-ai-connector
 */
// phpcs:ignoreFile -- WP-CLI 専用の検査コード。
$log_path = WP_CONTENT_DIR . '/debug.log';
if ( is_file( $log_path ) && filesize( $log_path ) > 0 ) {
	fwrite( STDERR, file_get_contents( $log_path ) );
	throw new RuntimeException( 'WordPress のデバッグログが空ではありません' );
}
echo "Debug log is empty\n";
