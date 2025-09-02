<?php
/**
 * Scripts and Styles Enqueuing
 * 
 * @package StarterTheme
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue Scripts and Styles
 */
function starter_theme_scripts() {
	// Check if we're in development mode
	$is_dev = defined( 'WP_DEBUG' ) && WP_DEBUG;
	
	if ( $is_dev ) {
		// Development mode - use Vite dev server for assets
		wp_enqueue_script( 'vite-client', 'http://localhost:3000/@vite/client', array(), null, false );
		wp_enqueue_script( 'starter-theme-js', 'http://localhost:3000/wp-content/themes/starter-theme/assets/js/main.ts', array(), null, true );
		wp_enqueue_style( 'starter-theme-css', 'http://localhost:3000/wp-content/themes/starter-theme/assets/css/main.css', array(), null );
		
		// Add Browser-Sync snippet for PHP auto-refresh
		if ( ! is_admin() ) {
			echo '<script async src="http://localhost:3001/browser-sync/browser-sync-client.js"></script>';
		}
	} else {
		// Production mode - use built assets with manifest.json
		$manifestPath = get_theme_file_path('dist/.vite/manifest.json');
		
		if ( file_exists( $manifestPath ) ) {
			$manifest = json_decode( file_get_contents( $manifestPath ), true );
			
			// Enqueue CSS
			if ( isset( $manifest['wp-content/themes/starter-theme/assets/css/main.css'] ) ) {
				wp_enqueue_style( 'starter-theme-css', get_theme_file_uri('dist/' . $manifest['wp-content/themes/starter-theme/assets/css/main.css']['file']), array(), null );
			}
			
			// Enqueue JS
			if ( isset( $manifest['wp-content/themes/starter-theme/assets/js/main.ts'] ) ) {
				wp_enqueue_script( 'starter-theme-js', get_theme_file_uri('dist/' . $manifest['wp-content/themes/starter-theme/assets/js/main.ts']['file']), array(), null, true );
			}
		}
	}
	
	// Enqueue Alpine.js from CDN with version pinning for better caching
	wp_enqueue_script( 'alpinejs', 'https://unpkg.com/alpinejs@3.13.5/dist/cdn.min.js', array(), '3.13.5', true );
}
add_action( 'wp_enqueue_scripts', 'starter_theme_scripts' );
