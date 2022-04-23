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

const oneIconsRegex = /resources\/icons\/(.*)\.svg$/;

// NOTE: This solution is used to override the default Laravel Mix configuration
//       Keep checking in the future for features that will allow simpler overrides

Mix.listen('configReady', function(config) {
    const rules = config.module.rules;
    const targetRe = /(\.(png|jpe?g|gif|webp)$|^((?!font).)*\.svg$)/;

    for (let rule of rules) {
        if (rule.test.toString() == targetRe.toString()) {
            rule.exclude = oneIconsRegex;
            break;
        }
    }
});

mix.ts("resources/assets/js/app.js", "public/js")
    .postCss("resources/assets/css/app.css", "public/css")
    .tailwind()
    .version()
    .sourceMaps(
        ! mix.inProduction ()
    );
