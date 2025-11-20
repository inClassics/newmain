const gulp = require("gulp");
const sass = require("gulp-sass")(require("sass"));
const postcss = require("gulp-postcss");
const autoprefixer = require("autoprefixer");
const cleanCSS = require("gulp-clean-css"); // ✅ Minify CSS

// Paths
const paths = {
  scss: "./src/scss/**/*.scss", // Watch all SCSS files in src/scss, including partials
  cssOutput: "./custom/css", // Output compiled CSS to custom/css
};

// Compile SCSS into custom/css/style.css and autoprefix
gulp.task("styles", function () {
  return gulp
    .src(paths.scss)
    .pipe(sass().on("error", sass.logError))
    .pipe(postcss([autoprefixer()])) // Add vendor prefixes to CSS
    .pipe(cleanCSS({ level: 2 })) // ✅ Minify CSS
    .pipe(gulp.dest(paths.cssOutput)); // Outputs to custom/css
});

// Watch for changes in SCSS files
gulp.task("watch", function () {
  gulp.watch(paths.scss, gulp.series("styles"));
});

// Default task to run SCSS tasks
gulp.task("default", gulp.series("styles", "watch"));
