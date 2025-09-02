<?php
/**
 * Template part for displaying a message when posts are not found
 *
 * @package StarterTheme
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<section class="no-results not-found text-center py-16">
	<header class="page-header mb-8">
		<h1 class="page-title text-4xl font-bold text-gray-900 mb-4">
			<?php esc_html_e( 'Nothing Found', 'starter-theme' ); ?>
		</h1>
	</header>

	<div class="page-content max-w-2xl mx-auto">
		<?php if ( is_search() ) : ?>
			<div class="mb-8">
				<p class="text-lg text-gray-600 mb-4">
					<?php esc_html_e( 'Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'starter-theme' ); ?>
				</p>
				
				<?php get_search_form(); ?>
			</div>
			
		<?php elseif ( is_home() && current_user_can( 'publish_posts' ) ) : ?>
			<p class="text-lg text-gray-600 mb-4">
				<?php
				printf(
					wp_kses(
						__( 'Ready to publish your first post? <a href="%1$s">Get started here</a>.', 'starter-theme' ),
						array(
							'a' => array(
								'href' => array(),
							),
						)
					),
					esc_url( admin_url( 'post-new.php' ) )
				);
				?>
			</p>
			
		<?php elseif ( is_search() ) : ?>
			<p class="text-lg text-gray-600 mb-4">
				<?php esc_html_e( 'It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.', 'starter-theme' ); ?>
			</p>
			
			<?php get_search_form(); ?>
			
		<?php else : ?>
			<p class="text-lg text-gray-600 mb-4">
				<?php esc_html_e( 'It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.', 'starter-theme' ); ?>
			</p>
			
			<?php get_search_form(); ?>
		<?php endif; ?>
		
		<div class="mt-8">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors duration-200">
				<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
				</svg>
				<?php esc_html_e( 'Back to Home', 'starter-theme' ); ?>
			</a>
		</div>
	</div>
</section>
