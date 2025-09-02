<?php
/**
 * Starter Theme Functions
 * 
 * @package StarterTheme
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Define theme constants
define( 'STARTER_THEME_VERSION', '1.0.0' );
define( 'STARTER_THEME_DIR', get_template_directory() );
define( 'STARTER_THEME_URI', get_template_directory_uri() );

// Include performance optimizations
require_once STARTER_THEME_DIR . '/inc/performance.php';

// Include organized function files
require_once STARTER_THEME_DIR . '/functions/enqueue.php';
require_once STARTER_THEME_DIR . '/functions/content.php';
require_once STARTER_THEME_DIR . '/functions/utilities.php';
require_once STARTER_THEME_DIR . '/functions/security.php';
require_once STARTER_THEME_DIR . '/functions/theme-setup.php';

/**
 * Theme initialization
 */
function starter_theme_init() {
	// Load text domain for translations
	load_theme_textdomain( 'starter-theme', STARTER_THEME_DIR . '/languages' );
}
add_action( 'after_setup_theme', 'starter_theme_init' );

/**
 * Add theme support for customizer
 */
function starter_theme_customizer_support() {
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'custom-logo', array(
		'height'      => 100,
		'width'       => 400,
		'flex-height' => true,
		'flex-width'  => true,
	) );
}
add_action( 'after_setup_theme', 'starter_theme_customizer_support' );
