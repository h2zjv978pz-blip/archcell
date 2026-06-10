let mix = require('laravel-mix');

mix.styles([
    // 'public/_frontend/assets/vendor/fontawesome/css/all.css',
    // 'public/_frontend/assets/vendor/pe-icon-7-stroke/css/pe-icon-7-stroke.css',
    'public/_frontend/assets/vendor/bootstrap/css/bootstrap.css',
    'public/_frontend/assets/css/owl.carousel.min.css',
    'public/_frontend/assets/css/owl.theme.default.min.css',
    'public/_frontend/assets/css/magnific-popup.css',
    'public/_frontend/assets/css/perfect-scrollbar.css',
    // 'public/_frontend/assets/vendor/fotorama-4.6.4/fotorama.css',
    // 'public/_frontend/assets/css/CustomStyle.css'
], 'public/_frontend/assets/css/morph.css');

mix.combine([
    'public/_frontend/assets/js/jquery-2.x-git.min.js',
    'public/_frontend/assets/vendor/bootstrap/js/bootstrap.bundle.min.js',
    'public/_frontend/assets/js/owl.carousel.min.js',
    'public/_frontend/assets/js/waypoints.min.js',
    'public/_frontend/assets/js/jquery.counterup.min.js',
    'public/_frontend/assets/js/jquery.magnific-popup.min.js',
    'public/_frontend/assets/js/isotope.pkgd.min.js',
    'public/_frontend/assets/vendor/fotorama-4.6.4/fotorama.js',
    'public/_frontend/assets/vendor/mixitup-3/mixitup.min.js',
    'public/_frontend/assets/js/myscript.js',
], 'public/_frontend/assets/js/morph.js');
