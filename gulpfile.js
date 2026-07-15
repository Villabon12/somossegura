const gulp = require('gulp');
const concat = require('gulp-concat');
const uglify = require('gulp-uglify');
const cleanCSS = require('gulp-clean-css');
const rename = require('gulp-rename');
const sourcemaps = require('gulp-sourcemaps');
const imagemin = require('gulp-imagemin');
const browserSync = require('browser-sync').create();

// Rutas de tus archivos
const paths = {
    js: [
        'public/assets/js/jquery.js',
        'public/assets/js/popper.min.js',
        'public/assets/js/bootstrap.min.js',
        'public/assets/js/imagesloaded.pkgd.min.js',
        'public/assets/js/slick.js',
        'public/assets/js/theia-sticky-sidebar.min.js',
        'public/assets/js/ResizeSensor.min.js',
        'public/assets/js/owl.carousel.min.js',
        'public/assets/js/isotope.pkgd.min.js',
        'public/assets/js/packery-mode.pkgd.min.js',
        'public/assets/js/jquery.fitvids.js',
        'public/assets/js/jquery.magnific-popup.min.js',
        'public/assets/js/simple-scrollbar.min.js',
        'public/assets/js/scrolla.jquery.min.js',
        'public/assets/js/odometer.min.js',
        'public/assets/js/isInViewport.jquery.js',
        'public/assets/js/TweenMax.min.js',
        'public/assets/js/main.js'
    ],
    css: [
        'public/assets/css/bootstrap.min.css',
        'public/assets/css/magnific-popup.css',
        'public/assets/css/owl.carousel.min.css',
        'public/assets/css/simple-scrollbar.css',
        'public/assets/css/odometer-theme-default.css',
        'public/assets/css/fontawesome.min.css',
        'public/assets/css/icomoon.css',
        'public/assets/css/style.css'
    ],
    images: 'public/assets/uploads/images/*',
    watch: {
        php: '**/*.php',
        js: 'public/assets/js/*.js',
        css: 'public/assets/css/*.css'
    }
};

// Tarea: Minificar y combinar JS
gulp.task('scripts', () => {
    return gulp.src(paths.js)
        .pipe(sourcemaps.init())
        .pipe(concat('scripts.min.js'))
        .pipe(uglify().on('error', console.error))
        .pipe(sourcemaps.write('.'))
        .pipe(gulp.dest('assets/js/dist'))
        .pipe(browserSync.stream());
});

// Tarea: Minificar y combinar CSS
gulp.task('styles', () => {
    return gulp.src(paths.css)
        .pipe(sourcemaps.init())
        .pipe(concat('styles.min.css'))
        .pipe(cleanCSS())
        .pipe(rename({ suffix: '.min' }))
        .pipe(sourcemaps.write('.'))
        .pipe(gulp.dest('assets/css/dist'))
        .pipe(browserSync.stream());
});

// Tarea: Optimizar imágenes
gulp.task('images', () => {
    return gulp.src(paths.images)
        .pipe(imagemin([
            imagemin.mozjpeg({ quality: 75, progressive: true }),
            imagemin.optipng({ optimizationLevel: 5 }),
            imagemin.svgo()
        ]))
        .pipe(gulp.dest('public/assets/uploads/images-optimized'));
});

// Tarea: Recargar navegador
gulp.task('reload', (done) => {
    browserSync.reload();
    done();
});

// Tarea: Servidor local con Live Reload
gulp.task('serve', () => {
    browserSync.init({
        proxy: "localhost/tu-proyecto", // Cambia por tu URL local
        files: ["**/*.php", "public/assets/**/*"]
    });

    gulp.watch(paths.watch.php, gulp.series('reload'));
    gulp.watch(paths.watch.js, gulp.series('scripts'));
    gulp.watch(paths.watch.css, gulp.series('styles'));
});

// Tarea por defecto
gulp.task('default', gulp.parallel('scripts', 'styles', 'serve'));

// Define las tareas por separado
gulp.task('scripts-prod', function () {
    return gulp.src(paths.js)
        .pipe(concat('scripts.min.js'))
        .pipe(uglify())
        .pipe(gulp.dest('public/assets/js/dist'));
});

gulp.task('styles-prod', function () {
    return gulp.src(paths.css)
        .pipe(concat('styles.min.css'))
        .pipe(cleanCSS())
        .pipe(gulp.dest('public/assets/css/dist'));
});

// Ahora sí, usa gulp.series con los nombres de las tareas
gulp.task('build', gulp.series('scripts-prod', 'styles-prod'));