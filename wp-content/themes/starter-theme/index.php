<?php
/**
 * The main template file
 *
 * @package StarterTheme
 */

get_header(); ?>

<main id="main" class="min-h-screen bg-gray-50 py-8">
  <div class="container mx-auto px-4">
    
    <?php if ( WP_DEBUG ) : ?>
      <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-4">
        <strong>Debug Mode Active!</strong> WordPress debugging is enabled.
      </div>
    <?php endif; ?>
    
    <?php if ( have_posts() ) : ?>
      
      <header class="page-header mb-8">
        <?php if ( is_home() && ! is_front_page() ) : ?>
          <h1 class="page-title text-3xl font-bold text-gray-900">
            <?php single_post_title(); ?>
          </h1>
        <?php elseif ( is_search() ) : ?>
          <h1 class="page-title text-3xl font-bold text-gray-900">
            <?php printf( esc_html__( 'Search Results for: %s', 'starter-theme' ), '<span class="text-blue-600">' . get_search_query() . '</span>' ); ?>
          </h1>
        <?php elseif ( is_archive() ) : ?>
          <h1 class="page-title text-3xl font-bold text-gray-900">
            <?php the_archive_title(); ?>
          </h1>
          <?php the_archive_description( '<div class="archive-description text-gray-600 mt-2">', '</div>' ); ?>
        <?php endif; ?>
      </header>
      
      <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        <?php while ( have_posts() ) : the_post(); ?>
          <?php get_template_part( 'template-parts/content' ); ?>
        <?php endwhile; ?>
      </div>
      
      <?php
      // Pagination
      the_posts_pagination( array(
        'mid_size'  => 2,
        'prev_text' => '← Previous',
        'next_text' => 'Next →',
        'class'     => 'mt-8',
      ) );
      ?>
      
    <?php else : ?>
      <?php get_template_part( 'template-parts/content', 'none' ); ?>
    <?php endif; ?>
    
  </div>
</main>

<?php get_footer(); ?>
