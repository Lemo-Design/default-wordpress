<?php
/**
 * Performance Optimizations for Starter Theme
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Performance Optimizations
 */
function starter_theme_performance_optimizations() {
	// Add resource hints for faster loading
	add_filter( 'wp_resource_hints', function( $hints, $relation_type ) {
		if ( 'dns-prefetch' === $relation_type ) {
			$hints[] = '//unpkg.com';
			$hints[] = '//fonts.googleapis.com';
		}
		return $hints;
	}, 10, 2 );

	// Remove unnecessary WordPress features for better performance
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head' );
	
	// Disable emojis for better performance
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	
	// Remove REST API link (if not using headless)
	remove_action( 'wp_head', 'rest_output_link_wp_head' );
	
	// Remove oEmbed discovery links
	remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
}
add_action( 'init', 'starter_theme_performance_optimizations' );

/**
 * Optimize WordPress queries
 */
function starter_theme_optimize_queries( $query ) {
	// Only optimize frontend queries
	if ( ! is_admin() && $query->is_main_query() ) {
		// Limit post queries for better performance
		$query->set( 'posts_per_page', 10 );
		
		// Optimize meta queries
		$query->set( 'no_found_rows', true );
	}
}
add_action( 'pre_get_posts', 'starter_theme_optimize_queries' );

/**
 * Defer non-critical JavaScript
 */
function starter_theme_defer_js( $tag, $handle, $src ) {
	// Defer Alpine.js for better performance
	if ( 'alpinejs' === $handle ) {
		return str_replace( ' src', ' defer src', $tag );
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'starter_theme_defer_js', 10, 3 );

/**
 * Add preload for critical resources
 */
function starter_theme_preload_resources() {
	// Vite handles asset preloading in development mode
	// In production, WordPress handles asset loading via enqueue
}
add_action( 'wp_head', 'starter_theme_preload_resources', 1 );

/**
 * Optimize images
 */
function starter_theme_image_optimizations() {
	// Add lazy loading to images
	add_filter( 'wp_get_attachment_image_attributes', function( $attr ) {
		$attr['loading'] = 'lazy';
		return $attr;
	} );
}
add_action( 'init', 'starter_theme_image_optimizations' );

/**
 * Cache control headers
 */
function starter_theme_cache_headers() {
	if ( ! is_admin() ) {
		// Cache CSS and JS for 1 year
		if ( is_page() || is_single() ) {
			header( 'Cache-Control: public, max-age=31536000' );
		}
	}
}
add_action( 'send_headers', 'starter_theme_cache_headers' );

/**
 * Add critical CSS inlining for production
 */
function starter_theme_critical_css() {
	if ( ! is_admin() && ! defined( 'WP_DEBUG' ) ) {
		// Inline critical CSS for above-the-fold content
		$critical_css = get_template_directory() . '/resources/css/critical.css';
		if ( file_exists( $critical_css ) ) {
			$css_content = file_get_contents( $critical_css );
			if ( $css_content ) {
				echo '<style id="critical-css">' . $css_content . '</style>' . "\n";
			}
		}
	}
}
add_action( 'wp_head', 'starter_theme_critical_css', 1 );

/**
 * Optimize WordPress admin
 */
function starter_theme_admin_optimizations() {
	if ( is_admin() ) {
		// Remove unnecessary admin features
		remove_action( 'admin_head', 'wp_generator' );
		remove_action( 'admin_head', 'wlwmanifest_link' );
		remove_action( 'admin_head', 'rsd_link' );
	}
}
add_action( 'admin_init', 'starter_theme_admin_optimizations' );


