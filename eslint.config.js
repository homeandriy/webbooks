module.exports = [
  {
    files: ['scripts/**/*.js'],
    languageOptions: {
      ecmaVersion: 2022,
      sourceType: 'script',
      globals: { process: 'readonly', console: 'readonly' },
    },
    rules: { 'no-undef': 'error', 'no-redeclare': 'error' },
  },
  {
    files: ['vite.config.mjs', 'src/**/*.js', 'assets/js/author-support.js', 'assets/js/ajax-client.js', 'assets/js/ajax-filter.js', 'assets/js/search-ui.js', 'assets/portfolio/js/portfolio.js'],
    languageOptions: {
      ecmaVersion: 2022,
      sourceType: 'module',
      globals: { document: 'readonly', window: 'readonly', history: 'readonly', URL: 'readonly', console: 'readonly', fetch: 'readonly', URLSearchParams: 'readonly', FormData: 'readonly', Blob: 'readonly', File: 'readonly', Element: 'readonly', HTMLElement: 'readonly', HTMLImageElement: 'readonly', HTMLButtonElement: 'readonly', HTMLInputElement: 'readonly', IntersectionObserver: 'readonly' },
    },
    rules: { 'no-undef': 'error', 'no-redeclare': 'error' },
  },
  {
    files: [
      'assets/js/functions.js'
    ],
    languageOptions: {
      ecmaVersion: 2021,
      sourceType: 'script',
      globals: {
        window: 'readonly',
        document: 'readonly',
        navigator: 'readonly',
        location: 'readonly',
        history: 'readonly',
        ajaxurl: 'readonly',
        MutationObserver: 'readonly',
        FormData: 'readonly',
        URL: 'readonly',
        URLSearchParams: 'readonly',
        IntersectionObserver: 'readonly',
        requestAnimationFrame: 'readonly',
        setTimeout: 'readonly',
        clearTimeout: 'readonly',
        setInterval: 'readonly',
        clearInterval: 'readonly',
        console: 'readonly',
        fetch: 'readonly',
        Blob: 'readonly',
        File: 'readonly',
        webbooksConfig: 'readonly',
        webbooksLoader: 'readonly',
        webbooksAjax: 'readonly',
      },
    },
    rules: { 'no-undef': 'error', 'no-redeclare': 'error' },
  },
];
