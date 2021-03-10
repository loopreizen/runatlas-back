const mix = require('laravel-mix');
const SVGSpritemapPlugin = require('svg-spritemap-webpack-plugin');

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

mix.webpackConfig({
	plugins: [
		new SVGSpritemapPlugin('resources/icons/glyphicons/basic/standalone/*.svg' ,{
			output: {
				filename: 'images/icons/gib.svg'
			},
			sprite: {
				prefix: 'b-'
			}
		}),
		new SVGSpritemapPlugin('resources/icons/runatlas/standalone/*.svg' ,{
			output: {
				filename: 'images/icons/rai.svg'
			},
			sprite: {
				prefix: 'ra-'
			}
		}),
		new SVGSpritemapPlugin('resources/icons/glyphicons/halflings/standalone/*.svg' ,{
			output: {
				filename: 'images/icons/gih.svg'
			},
			sprite: {
				prefix: 'h-'
			}
		}),
		new SVGSpritemapPlugin('resources/icons/glyphicons/filetypes/standalone/*.svg' ,{
			output: {
				filename: 'images/icons/gift.svg'
			},
			sprite: {
				prefix: 'ft-'
			}
		})
	]
})
   .js('resources/js/app.js', 'public/js')
   .js('node_modules/slick-carousel/slick/slick.min.js', 'public/js/slider.js')
   .js('node_modules/@glidejs/glide/dist/glide.min.js', 'public/js/glide.min.js')
   .sass('resources/sass/app.scss', 'public/css')
   .copy('resources/icons/svg/icons.svg', 'public/images/icons')
   .copyDirectory('resources/fonts', 'public/fonts');
	mix.postCss('resources/css/pdf.css', 'public/css', [
		require('tailwindcss'),
	]);


