<?php
/**
 * Utility Functions
 * 
 * @package StarterTheme
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get theme version for cache busting
 */
function starter_theme_version() {
	$theme = wp_get_theme();
	return $theme->get( 'Version' );
}

/**
 * Check if we're in development mode
 */
function starter_theme_is_dev() {
	return defined( 'WP_DEBUG' ) && WP_DEBUG;
}

/**
 * Check if we're using Browser-Sync
 */
function starter_theme_is_browser_sync() {
	return isset( $_SERVER['HTTP_HOST'] ) && $_SERVER['HTTP_HOST'] === 'localhost:3001';
}

/**
 * Get asset URL with version
 */
function starter_theme_asset_url( $path, $file_path = null ) {
	$url = get_template_directory_uri() . '/assets/' . ltrim( $path, '/' );
	
	if ( $file_path && file_exists( $file_path ) ) {
		$url .= '?v=' . filemtime( $file_path );
	}
	
	return $url;
}

/**
 * Sanitize CSS classes
 */
function starter_theme_sanitize_classes( $classes ) {
	if ( is_string( $classes ) ) {
		$classes = explode( ' ', $classes );
	}
	
	$classes = array_map( 'sanitize_html_class', $classes );
	$classes = array_filter( $classes );
	
	return implode( ' ', $classes );
}

/**
 * Get current page type
 */
function starter_theme_get_page_type() {
	if ( is_home() ) {
		return 'home';
	} elseif ( is_single() ) {
		return 'single';
	} elseif ( is_page() ) {
		return 'page';
	} elseif ( is_archive() ) {
		return 'archive';
	} elseif ( is_search() ) {
		return 'search';
	} elseif ( is_404() ) {
		return '404';
	}
	
	return 'default';
}

/**
 * Debug function (only in development)
 */
function starter_theme_debug( $data, $title = '' ) {
	if ( ! starter_theme_is_dev() ) {
		return;
	}
	
	echo '<div style="background: #f1f1f1; padding: 10px; margin: 10px; border: 1px solid #ddd;">';
	if ( $title ) {
		echo '<h3>' . esc_html( $title ) . '</h3>';
	}
	echo '<pre>' . esc_html( print_r( $data, true ) ) . '</pre>';
	echo '</div>';
}

/**
 * Get image URL from theme assets
 * 
 * @param string $filename Image filename (e.g., 'logo.svg', 'hero.jpg')
 * @param bool $with_version Whether to append file modification time for cache busting
 * @return string Full URL to the image
 */
function starter_theme_image_url( $filename, $with_version = false ) {
	$image_path = STARTER_THEME_URI . '/assets/images/' . ltrim( $filename, '/' );
	
	if ( $with_version ) {
		$file_path = STARTER_THEME_DIR . '/assets/images/' . ltrim( $filename, '/' );
		if ( file_exists( $file_path ) ) {
			$image_path .= '?v=' . filemtime( $file_path );
		}
	}
	
	return $image_path;
}

/**
 * Get image path from theme assets
 * 
 * @param string $filename Image filename (e.g., 'logo.svg', 'hero.jpg')
 * @return string Full server path to the image
 */
function starter_theme_image_path( $filename ) {
	return STARTER_THEME_DIR . '/assets/images/' . ltrim( $filename, '/' );
}

/**
 * Check if image exists
 * 
 * @param string $filename Image filename
 * @return bool Whether the image file exists
 */
function starter_theme_image_exists( $filename ) {
	$file_path = starter_theme_image_path( $filename );
	return file_exists( $file_path );
}

/**
 * Shorter alias for image URL function
 * 
 * @param string $filename Image filename
 * @param bool $with_version Whether to append version for cache busting
 * @return string Full URL to the image
 */
function image_url( $filename, $with_version = false ) {
	return starter_theme_image_url( $filename, $with_version );
}
