<?php
/**
 * Template part for displaying posts
 *
 * @package StarterTheme
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300' ); ?>>
	
	<?php if ( has_post_thumbnail() ) : ?>
		<div class="aspect-w-16 aspect-h-9">
			<a href="<?php the_permalink(); ?>" class="block">
				<?php the_post_thumbnail( 'medium', array( 'class' => 'w-full h-48 object-cover hover:scale-105 transition-transform duration-300' ) ); ?>
			</a>
		</div>
	<?php endif; ?>
	
	<div class="p-6">
		<header class="entry-header mb-4">
			<?php if ( is_sticky() ) : ?>
				<span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full mb-2">Featured</span>
			<?php endif; ?>
			
			<h2 class="entry-title text-xl font-bold text-gray-900 mb-2">
				<a href="<?php the_permalink(); ?>" class="hover:text-blue-600 transition-colors duration-200">
					<?php the_title(); ?>
				</a>
			</h2>
			
			<div class="entry-meta flex flex-wrap items-center text-sm text-gray-500 space-x-4">
				<time datetime="<?php echo get_the_date( 'c' ); ?>" class="flex items-center">
					<svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
					</svg>
					<?php echo get_the_date(); ?>
				</time>
				
				<span class="flex items-center">
					<svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
					</svg>
					<?php the_author(); ?>
				</span>
				
				<?php if ( has_category() ) : ?>
					<span class="flex items-center">
						<svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
						</svg>
						<?php the_category( ', ' ); ?>
					</span>
				<?php endif; ?>
			</div>
		</header>
		
		<div class="entry-summary text-gray-700 mb-4">
			<?php the_excerpt(); ?>
		</div>
		
		<footer class="entry-footer">
			<a href="<?php the_permalink(); ?>" class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium transition-colors duration-200">
				Read More
				<svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
				</svg>
			</a>
		</footer>
	</div>
</article>
