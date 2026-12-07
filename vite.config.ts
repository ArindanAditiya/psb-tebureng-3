import fs from 'fs';
import path from 'path';
import tailwindcss from '@tailwindcss/vite';
import {defineConfig} from 'vite';

function getHtmlInputs(): Record<string, string> {
  const rootDir = __dirname;
  const entries: Record<string, string> = {};
  for (const file of fs.readdirSync(rootDir)) {
    if (file.endsWith('.html')) {
      const key = file.replace(/\.html$/, '');
      entries[key] = path.resolve(rootDir, file);
    }
  }
  return entries;
}

export default defineConfig(() => {
  return {
    plugins: [
      tailwindcss(),
      {
        name: 'inject-psb-runtime',
        transformIndexHtml(html) {
          if (html.includes('/src/psb-app.ts')) {
            return html;
          }
          return html.replace(
            '</body>',
            '  <script type="module" src="/src/psb-app.ts"></script>\n</body>'
          );
        },
      },
      {
        name: 'rewrite-root-to-landing-html',
        configureServer(server) {
          server.middlewares.use((req, _res, next) => {
            if (req.url === '/' || req.url === '/index.html') {
              req.url = '/1.1-landing-page-pesantren-tebuireng-3.html';
            }
            next();
          });
        },
        configurePreviewServer(server) {
          server.middlewares.use((req, _res, next) => {
            if (req.url === '/' || req.url === '/index.html') {
              req.url = '/1.1-landing-page-pesantren-tebuireng-3.html';
            }
            next();
          });
        },
      },
    ],
    resolve: {
      alias: {
        '@': path.resolve(__dirname, '.'),
      },
    },
    build: {
      rollupOptions: {
        input: getHtmlInputs(),
      },
    },
    server: {
      hmr: false,
      watch: null,
    },
  };
});
