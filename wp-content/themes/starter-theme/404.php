<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package StarterTheme
 */

get_header(); ?>

<main id="main" class="min-h-screen bg-gray-50 py-16">
  <div class="container mx-auto px-4 text-center">
    
    <div class="max-w-2xl mx-auto">
      <div class="mb-8">
        <h1 class="text-9xl font-bold text-gray-300 mb-4">404</h1>
        <h2 class="text-3xl font-bold text-gray-900 mb-4">
          <?php esc_html_e( 'Page Not Found', 'starter-theme' ); ?>
        </h2>
        <p class="text-lg text-gray-600 mb-8">
          <?php esc_html_e( 'The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.', 'starter-theme' ); ?>
        </p>
      </div>
      
      <div class="mb-8">
        <h3 class="text-xl font-semibold text-gray-900 mb-4">
          <?php esc_html_e( 'Try searching for something else:', 'starter-theme' ); ?>
        </h3>
        <?php get_search_form(); ?>
      </div>
      
      <div class="flex flex-col sm:flex-row gap-4 justify-center">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors duration-200">
          <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
          </svg>
          <?php esc_html_e( 'Back to Home', 'starter-theme' ); ?>
        </a>
        
        <a href="<?php echo esc_url( home_url( '/blog' ) ); ?>" class="inline-flex items-center px-6 py-3 bg-gray-600 text-white font-medium rounded-lg hover:bg-gray-700 transition-colors duration-200">
          <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
          </svg>
          <?php esc_html_e( 'View Blog', 'starter-theme' ); ?>
        </a>
      </div>
    </div>
    
  </div>
</main>

<?php get_footer(); ?>
