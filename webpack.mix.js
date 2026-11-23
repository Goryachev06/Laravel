const mix = require('laravel-mix');

mix
    .js('resources/js/main.js', 'public/js')
    .sass('resources/scss/styles.scss', 'public/css')
    .js('resources/js/app.js', 'public/js')
    .postCss('resources/css/app.css', 'public/css', [
        require('tailwindcss'),
    ])
    .sourceMaps();