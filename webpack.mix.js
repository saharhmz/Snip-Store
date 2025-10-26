const mix = require('laravel-mix');

mix.js('resources/js/admin/admin.js','public/js/admin')
    .sass('resources/scss/admin/admin.scss','public/css/admin');
