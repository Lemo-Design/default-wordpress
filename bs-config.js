module.exports = {
  proxy: 'localhost:8000', // Proxy to WordPress
  port: 3001, // Different port from Vite
  open: false, // Don't auto-open browser
  notify: false, // Disable notifications
  files: [
    'wp-content/themes/starter-theme/**/*.php', // Watch PHP files
    'wp-content/themes/starter-theme/**/*.html', // Watch HTML files
    'wp-content/themes/starter-theme/assets/**/*', // Watch assets
  ],
  ignore: ['node_modules', 'dist', 'src'],
  reloadDelay: 100, // Small delay to ensure file is saved
  reloadDebounce: 300, // Debounce reloads
  reloadThrottle: 0, // No throttling
  reloadOnRestart: true,
  // Don't interfere with Vite's CSS/JS serving
  snippetOptions: {
    ignorePaths: ['localhost:3000/**'],
  },
};
