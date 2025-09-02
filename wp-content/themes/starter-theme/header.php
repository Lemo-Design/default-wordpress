<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	
	<?php wp_head(); ?>
</head>

<body <?php body_class( 'bg-gray-50' ); ?>>
	
	<?php wp_body_open(); ?>

	<?php if ( WP_DEBUG ) : ?>
		<div class="fixed top-4 right-4 bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded z-50">
			<strong>Debug:</strong><br>
			Image URL: <?php echo image_url( 'logo-lemodesign.svg' ); ?><br>
			Theme URI: <?php echo STARTER_THEME_URI; ?><br>
			Theme Dir: <?php echo STARTER_THEME_DIR; ?>
		</div>
	<?php endif; ?>

	<div class="fixed bottom-[50px] left-4" x-data="{ open: false }">
    <!-- Popup menu -->
    <div 
      x-show="open" 
      x-transition:enter="transition ease-out duration-200"
      x-transition:enter-start="opacity-0 transform scale-95 translate-y-2"
      x-transition:enter-end="opacity-100 transform scale-100 translate-y-0"
      x-transition:leave="transition ease-in duration-150"
      x-transition:leave-start="opacity-100 transform scale-100 translate-y-0"
      x-transition:leave-end="opacity-0 transform scale-95 translate-y-2"
      @click.away="open = false"
      class="absolute bottom-12 left-0 bg-white rounded-lg shadow-xl border border-gray-200 overflow-hidden min-w-[150px] z-50"
    >
      <ul class="flex flex-col text-xs">
        <li>
          <a href="https://tailwindcss.com/docs" class="flex items-center px-2 py-2 border-b border-gray-200">
            TailwindCSS docs
          </a>
        </li>
        <li>
          <a href="https://alpinejs.dev/start-here" class="flex items-center px-2 py-2 border-b border-gray-200">
            Alpine.js docs
          </a>
        </li>
        <li>
          <a href="https://developer.wordpress.org/reference/" class="flex items-center px-2 py-2">
            WordPress codex
          </a>
        </li>
      </ul>
    </div>
    <div class="relative">
      <!-- Logo button -->
      <button @click="open = !open" class="focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 rounded-full transition-all duration-200 hover:scale-110">
        <img src="<?php echo image_url( 'logo-lemodesign.svg' ); ?>" alt="Logo" class="w-[32px] h-[32px] rounded-full shadow-lg">
      </button>
      <div class="text-xs absolute top-[-10px] right-[-10px] aspect-square bg-green-600 text-white rounded-full p-1 flex items-center gap-1">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-3 animate-spin">
          <path fill-rule="evenodd" d="M13.836 2.477a.75.75 0 0 1 .75.75v3.182a.75.75 0 0 1-.75.75h-3.182a.75.75 0 0 1 0-1.5h1.37l-.84-.841a4.5 4.5 0 0 0-7.08.932.75.75 0 0 1-1.3-.75 6 6 0 0 1 9.44-1.242l.842.84V3.227a.75.75 0 0 1 .75-.75Zm-.911 7.5A.75.75 0 0 1 13.199 11a6 6 0 0 1-9.44 1.241l-.84-.84v1.371a.75.75 0 0 1-1.5 0V9.591a.75.75 0 0 1 .75-.75H5.35a.75.75 0 0 1 0 1.5H3.98l.841.841a4.5 4.5 0 0 0 7.08-.932.75.75 0 0 1 1.025-.273Z" clip-rule="evenodd" />
        </svg>
      </div>
    </div>    
  </div>
