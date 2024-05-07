const mix = require('laravel-mix');

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel applications. By default, we are compiling the CSS
 | file for the application as well as bundling up all the JS files.
 |
 */
mix.combine(['resources/js/jquery.min.js', 'resources/js/bootstrap.min.js'], 'public/js/app.min.js');
mix.combine(['resources/css/bootstrap.min.css', 'resources/css/app.css'], "public/css/app.min.css");
