const mix = require('laravel-mix');
var path = require('path');

require ('laravel-mix-tailwind');

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel application. By default, we are compiling the Sass
 | file for the application as well as bundling up all the JS files.
 |
 */


mix.ts("resources/assets/js/app.js", "public/js")
    .css("resources/assets/css/app.css", "public/css")
    .tailwind()
    .version()
    .sourceMaps(
        ! mix.inProduction ()
    );
