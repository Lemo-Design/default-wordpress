<?php
/**
 * Content Functions
 * 
 * @package StarterTheme
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Custom excerpt length
 */
function starter_theme_excerpt_length( $length ) {
	return 20;
}
add_filter( 'excerpt_length', 'starter_theme_excerpt_length' );

/**
 * Custom excerpt more
 */
function starter_theme_excerpt_more( $more ) {
	return '...';
}
add_filter( 'excerpt_more', 'starter_theme_excerpt_more' );

/**
 * Get post reading time
 */
function starter_theme_reading_time( $post_id = null ) {
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}
	
	$content = get_post_field( 'post_content', $post_id );
	$word_count = str_word_count( strip_tags( $content ) );
	$reading_time = ceil( $word_count / 200 ); // Average reading speed: 200 words per minute
	
	return $reading_time;
}

/**
 * Get post view count
 */
function starter_theme_post_views( $post_id = null ) {
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}
	
	$count_key = 'post_views_count';
	$count = get_post_meta( $post_id, $count_key, true );
	
	if ( $count == '' ) {
		$count = 0;
		delete_post_meta( $post_id, $count_key );
		add_post_meta( $post_id, $count_key, '0' );
	} else {
		$count++;
		update_post_meta( $post_id, $count_key, $count );
	}
	
	return $count;
}

/**
 * Get related posts
 */
function starter_theme_related_posts( $post_id = null, $limit = 3 ) {
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}
	
	$categories = wp_get_post_categories( $post_id );
	
	if ( empty( $categories ) ) {
		return array();
	}
	
	$args = array(
		'category__in'   => $categories,
		'post__not_in'   => array( $post_id ),
		'posts_per_page' => $limit,
		'orderby'        => 'rand',
	);
	
	return get_posts( $args );
}

/**
 * Get post navigation
 */
function starter_theme_post_navigation() {
	$prev_post = get_previous_post();
	$next_post = get_next_post();
	
	if ( ! $prev_post && ! $next_post ) {
		return;
	}
	
	echo '<nav class="post-navigation mt-8 pt-8 border-t border-gray-200">';
	echo '<div class="flex justify-between items-center">';
	
	if ( $prev_post ) {
		echo '<div class="prev-post">';
		echo '<a href="' . get_permalink( $prev_post ) . '" class="flex items-center text-blue-600 hover:text-blue-800 transition-colors">';
		echo '<svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">';
		echo '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>';
		echo '</svg>';
		echo '<span class="text-sm">' . get_the_title( $prev_post ) . '</span>';
		echo '</a>';
		echo '</div>';
	} else {
		echo '<div></div>';
	}
	
	if ( $next_post ) {
		echo '<div class="next-post">';
		echo '<a href="' . get_permalink( $next_post ) . '" class="flex items-center text-blue-600 hover:text-blue-800 transition-colors">';
		echo '<span class="text-sm">' . get_the_title( $next_post ) . '</span>';
		echo '<svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">';
		echo '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>';
		echo '</svg>';
		echo '</a>';
		echo '</div>';
	} else {
		echo '<div></div>';
	}
	
	echo '</div>';
	echo '</nav>';
}

/**
 * Get breadcrumbs
 */
function starter_theme_breadcrumbs() {
	if ( is_home() || is_front_page() ) {
		return;
	}
	
	echo '<nav class="breadcrumbs text-sm text-gray-600 mb-4">';
	echo '<ol class="flex items-center space-x-2">';
	
	echo '<li><a href="' . home_url() . '" class="hover:text-blue-600 transition-colors">Home</a></li>';
	
	if ( is_category() || is_single() ) {
		echo '<li><span class="mx-2">/</span></li>';
		the_category( ' / ' );
	}
	
	if ( is_single() ) {
		echo '<li><span class="mx-2">/</span></li>';
		echo '<li>' . get_the_title() . '</li>';
	}
	
	if ( is_page() ) {
		echo '<li><span class="mx-2">/</span></li>';
		echo '<li>' . get_the_title() . '</li>';
	}
	
	if ( is_search() ) {
		echo '<li><span class="mx-2">/</span></li>';
		echo '<li>Search Results</li>';
	}
	
	if ( is_404() ) {
		echo '<li><span class="mx-2">/</span></li>';
		echo '<li>Page Not Found</li>';
	}
	
	echo '</ol>';
	echo '</nav>';
}
