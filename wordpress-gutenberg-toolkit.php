<?php
/**
 * Plugin Name: Gutenberg Notice Toolkit
 * Description: An accessible, configurable notice block for WordPress.
 * Version: 0.1.0
 * Requires at least: 6.3
 * Requires PHP: 8.0
 * License: GPL-2.0-or-later
 * Text Domain: gutenberg-notice-toolkit
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'init', static function () {
    register_block_type( __DIR__ . '/blocks/notice' );
} );
