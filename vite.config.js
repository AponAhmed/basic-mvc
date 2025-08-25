import { defineConfig } from 'vite';
import path from 'path';

export default defineConfig({
  root: path.resolve('./resources/assets'),
  build: {
    outDir: path.resolve('./public/build'),
    emptyOutDir: true,
    manifest: true,
    rollupOptions: {
      input: {
        app: path.resolve('./resources/assets/js/app.js'),
        style: path.resolve('./resources/assets/css/app.css'),
      },
      output: {
        entryFileNames: 'assets/[name].[hash].js',
        chunkFileNames: 'assets/[name].[hash].js',
        assetFileNames: 'assets/[name].[hash].[ext]',
      },
    },
  },
});
