<?php
/**
 * YES Theme bootstrap.
 *
 * Loads modular includes from /inc. No logic lives in this file.
 *
 * @package yestheme
 */

defined( 'ABSPATH' ) || exit;

define( 'YESTHEME_VERSION', '1.0.0' );
define( 'YESTHEME_DIR', get_template_directory() );
define( 'YESTHEME_URI', get_template_directory_uri() );

require YESTHEME_DIR . '/inc/setup.php';
require YESTHEME_DIR . '/inc/customizer.php';
require YESTHEME_DIR . '/inc/blog.php';
require YESTHEME_DIR . '/inc/enqueue.php';
require YESTHEME_DIR . '/inc/cleanup.php';
require YESTHEME_DIR . '/inc/blocks.php';
require YESTHEME_DIR . '/inc/meta.php';
require YESTHEME_DIR . '/inc/schema.php';
require YESTHEME_DIR . '/inc/reviews.php';
require YESTHEME_DIR . '/inc/cf7.php';
require YESTHEME_DIR . '/inc/updates.php';
