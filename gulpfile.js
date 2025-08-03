import { src, dest, watch, series } from 'gulp';
import * as dartSass from 'sass';
import gulpSass from 'gulp-sass';
import webp from 'gulp-webp';
import avif from 'gulp-avif';

const sass = gulpSass(dartSass);

import terser from 'gulp-terser';

export function js ( done ) {
   src('src/js/**/*.js')
       .pipe(terser())
       .pipe(dest('build/js'));
    
    done();
}

export function css( done ) {
    src('src/scss/app.scss', {sourcemaps: true})
        .pipe( sass({
            style: 'compressed'
        }).on('error', sass.logError) )
        .pipe( dest('build/css', {sourcemaps: '.'}) );
    done()
}

export function images ( done ) {
    const options = {
        quality: 70,
        progressive: true,
        interlaced: true,
        optimizationLevel: 5,
    };

    src('src/img/**/*.{jpg,png}')
        .pipe(webp(options))
        .pipe(dest('build/img'));

    src('src/img/**/*.{jpg,png}')
        .pipe(avif(options))
        .pipe(dest('build/img'));

    done();
}

export function dev() {
    watch('src/scss/**/*.scss', css);
    watch('src/js/**/*.js', js);
    watch('src/img/**/*.{jpg,png}', images);
}

export default series(css, js, images, dev);