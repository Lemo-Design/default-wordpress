import { defineConfig } from 'vite';

export default defineConfig(({ command }) => {
  const isBuild = command === 'build';

  return {
    base: isBuild ? '/wp-content/themes/starter-theme/dist/' : '/',
    server: {
      port: 3000,
      cors: true,
      origin: 'http://localhost:8000',
    },
    build: {
      manifest: true,
      outDir: 'wp-content/themes/starter-theme/dist',
      rollupOptions: {
        input: [
          'wp-content/themes/starter-theme/assets/js/main.ts',
          'wp-content/themes/starter-theme/assets/css/main.css',
        ],
      },
    },
    css: {
      postcss: './postcss.config.js',
    },
  };
});
