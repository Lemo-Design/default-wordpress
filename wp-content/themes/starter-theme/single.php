<?php
/**
 * The template for displaying all single posts
 */

get_header(); ?>

<main id="main" class="min-h-screen bg-gray-50 py-8">
	
	<div class="container mx-auto px-4">
		
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'max-w-4xl mx-auto bg-white rounded-lg shadow-md overflow-hidden' ); ?>>
				
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="aspect-w-16 aspect-h-9">
						<?php the_post_thumbnail( 'large', array( 'class' => 'w-full h-64 md:h-96 object-cover' ) ); ?>
					</div>
				<?php endif; ?>
				
				<div class="p-6 md:p-8">
					
					<header class="entry-header mb-6">
						<h1 class="entry-title text-3xl md:text-4xl font-bold text-gray-900 mb-4">
							<?php the_title(); ?>
						</h1>
						
						<div class="entry-meta flex flex-wrap items-center text-sm text-gray-500 space-x-4">
							<time datetime="<?php echo get_the_date( 'c' ); ?>">
								<svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
									<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
								</svg>
								<?php echo get_the_date(); ?>
							</time>
							
							<span class="flex items-center">
								<svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
									<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
								</svg>
								<?php echo get_the_author(); ?>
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
					
					<div class="entry-content prose prose-lg max-w-none text-gray-700">
						<?php the_content(); ?>
						
						<?php
						wp_link_pages(
							array(
								'before' => '<div class="page-links text-sm text-gray-500 mt-8">' . __( 'Pages:', 'starter-theme' ),
								'after'  => '</div>',
							)
						);
						?>
					</div>
					
					<footer class="entry-footer mt-8 pt-6 border-t border-gray-200">
						
						<?php if ( has_tag() ) : ?>
							<div class="tags mb-4">
								<h3 class="text-sm font-semibold text-gray-900 mb-2">Tags:</h3>
								<div class="flex flex-wrap gap-2">
									<?php
									$tags = get_the_tags();
									if ( $tags ) {
										foreach ( $tags as $tag ) {
											echo '<a href="' . get_tag_link( $tag->term_id ) . '" class="inline-block px-3 py-1 bg-gray-100 text-gray-700 text-sm rounded-full hover:bg-gray-200 transition-colors duration-200">' . $tag->name . '</a>';
										}
									}
									?>
								</div>
							</div>
						<?php endif; ?>
						
						<div class="post-navigation flex justify-between">
							<div class="prev-post">
								<?php
								$prev_post = get_previous_post();
								if ( $prev_post ) :
									?>
									<a href="<?php echo get_permalink( $prev_post ); ?>" class="inline-flex items-center text-sm text-gray-600 hover:text-blue-600 transition-colors duration-200">
										<svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
											<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
										</svg>
										Previous Post
									</a>
								<?php endif; ?>
							</div>
							
							<div class="next-post">
								<?php
								$next_post = get_next_post();
								if ( $next_post ) :
									?>
									<a href="<?php echo get_permalink( $next_post ); ?>" class="inline-flex items-center text-sm text-gray-600 hover:text-blue-600 transition-colors duration-200">
										Next Post
										<svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
											<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
										</svg>
									</a>
								<?php endif; ?>
							</div>
						</div>
						
					</footer>
					
				</div>
				
			</article>
			
			<?php
			// If comments are open or we have at least one comment, load up the comment template.
			if ( comments_open() || get_comments_number() ) :
				comments_template();
			endif;
			?>
			
		<?php endwhile; ?>
		
	</div>
	
</main>

<?php get_footer(); ?>
