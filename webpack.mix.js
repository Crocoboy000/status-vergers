let mix = require('laravel-mix');

// JavaScript
mix.js('resources/js/app.js', 'public/js');

// Configure webpack
mix.webpackConfig({
    stats: {
        children: true,
    }
});

// CSS processing
mix.postCss('resources/css/app.css', 'public/css', [
    require('tailwindcss'),
    require('autoprefixer'),
]);

// Soft UI Dashboard assets
mix.sass('public/assets/scss/soft-ui-dashboard.scss', 'public/assets/css');

// Version and cache busting in production
if (mix.inProduction()) {
    mix.version();
}

// Browser sync for local development
if (!mix.inProduction()) {
    mix.browserSync('localhost:8000');
}
