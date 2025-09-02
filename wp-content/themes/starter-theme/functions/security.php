<?php
/**
 * Security Functions
 * 
 * @package StarterTheme
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Remove WordPress version from head
 */
remove_action( 'wp_head', 'wp_generator' );

/**
 * Remove WordPress version from RSS feeds
 */
function starter_theme_remove_version_from_rss() {
	return '';
}
add_filter( 'the_generator', 'starter_theme_remove_version_from_rss' );

/**
 * Remove WordPress version from scripts and styles
 */
function starter_theme_remove_version_from_assets( $src ) {
	if ( strpos( $src, 'ver=' ) ) {
		$src = remove_query_arg( 'ver', $src );
	}
	return $src;
}
add_filter( 'style_loader_src', 'starter_theme_remove_version_from_assets', 999 );
add_filter( 'script_loader_src', 'starter_theme_remove_version_from_assets', 999 );

/**
 * Disable XML-RPC
 */
add_filter( 'xmlrpc_enabled', '__return_false' );

/**
 * Remove unnecessary WordPress head links
 */
function starter_theme_remove_head_links() {
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head' );
}
add_action( 'init', 'starter_theme_remove_head_links' );

/**
 * Hide login errors
 */
function starter_theme_hide_login_errors() {
	return 'Something is wrong!';
}
add_filter( 'login_errors', 'starter_theme_hide_login_errors' );

/**
 * Disable file editing in admin
 */
if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
	define( 'DISALLOW_FILE_EDIT', true );
}

/**
 * Add security headers
 */
function starter_theme_security_headers() {
	if ( ! is_admin() ) {
		header( 'X-Content-Type-Options: nosniff' );
		header( 'X-Frame-Options: SAMEORIGIN' );
		header( 'X-XSS-Protection: 1; mode=block' );
		header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	}
}
add_action( 'send_headers', 'starter_theme_security_headers' );

/**
 * Disable user enumeration
 */
function starter_theme_disable_user_enumeration() {
	if ( preg_match( '/author=([0-9]*)/i', $_SERVER['QUERY_STRING'] ) ) {
		wp_die( 'Author parameter is forbidden' );
	}
}
add_action( 'template_redirect', 'starter_theme_disable_user_enumeration' );

/**
 * Remove admin bar for non-admin users
 */
function starter_theme_remove_admin_bar() {
	if ( ! current_user_can( 'administrator' ) ) {
		show_admin_bar( false );
	}
}
add_action( 'after_setup_theme', 'starter_theme_remove_admin_bar' );

/**
 * Disable directory browsing
 */
function starter_theme_disable_directory_browsing() {
	if ( ! is_admin() ) {
		header( 'Options -Indexes' );
	}
}
add_action( 'send_headers', 'starter_theme_disable_directory_browsing' );

/**
 * Sanitize file names
 */
function starter_theme_sanitize_file_name( $filename ) {
	$filename = sanitize_file_name( $filename );
	$filename = str_replace( array( ' ', '_' ), '-', $filename );
	$filename = strtolower( $filename );
	return $filename;
}
add_filter( 'sanitize_file_name', 'starter_theme_sanitize_file_name' );

/**
 * Limit login attempts (basic implementation)
 */
function starter_theme_check_attempted_login( $user, $username, $password ) {
	if ( ! empty( $username ) ) {
		$attempted_login = get_transient( 'attempted_login' );
		
		if ( $attempted_login === false ) {
			$attempted_login = array();
		}
		
		$ip = $_SERVER['REMOTE_ADDR'];
		$user_attempts = isset( $attempted_login[ $ip ] ) ? $attempted_login[ $ip ] : 0;
		
		if ( $user_attempts > 5 ) {
			$until = get_option( 'gmt_offset' ) * 3600 + time();
			return new WP_Error( 'too_many_attempts', sprintf( __( 'Too many failed login attempts, please try again in %d minutes.', 'starter-theme' ), round( ( $until - time() ) / 60 ) ) );
		}
		
		$attempted_login[ $ip ] = $user_attempts + 1;
		set_transient( 'attempted_login', $attempted_login, 300 );
	}
	
	return $user;
}
add_filter( 'authenticate', 'starter_theme_check_attempted_login', 30, 3 );

/**
 * Clear login attempts on successful login
 */
function starter_theme_clear_attempted_login() {
	$attempted_login = get_transient( 'attempted_login' );
	
	if ( $attempted_login ) {
		$ip = $_SERVER['REMOTE_ADDR'];
		unset( $attempted_login[ $ip ] );
		set_transient( 'attempted_login', $attempted_login, 300 );
	}
}
add_action( 'wp_login', 'starter_theme_clear_attempted_login' );
