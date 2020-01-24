<!DOCTYPE html>
<html class="no-js">
<head lang="{{ app()->getLocale() }}">
	{{-- TITLE TAG --}}
	<title>{{ config('app.name') }}</title>

	{{-- META TAGS --}}
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

	<meta name="csrf-token" content="{{ csrf_token() }}">

	{{-- STYLE TAGS --}}
	<link rel="stylesheet" type="text/css" href="{{ asset('css/slider.css') }}">
	<link rel="stylesheet" type="text/css" href="{{ asset('css/app.css') }}">
	
	<style type="text/css">
		.usps > ul{
			justify-content: center;
			padding: 10px 0px;
		}

		.usps > ul > li{
			padding-left: 20px;
		}

		.logo{
			width: 175px;
		}
		.slick-slide{
			transition: 0.4s;
			transform: scale(0.9);
			opacity: 0.5;
		}
		.slick-current{
			transform: scale(1.0);
			opacity: 1;
		}

		.content-section{
			padding-bottom: 50px;
		}
		#carousel{
			background-color: #F5F5F5;
			padding-bottom: 100px;
			margin-bottom: -50px;
		}
		#testamonials{
			background-color: #F0F0F0;
		}
	</style>

	@stack('style')

</head>
<body>
@IE
	HALLO, JE GEBRUIKT IE
@endIE
	
	@yield('header')

	<main id="app">
		@yield('main')
	</main>

	@yield('footer')
	{{-- FOOTER --}}

	{{-- TESTAMONIALS --}}
	<section id="testamonials" class="content-section text-center">
		<div class="grid-x grid-padding-x">
			<div class="large-6 large-offset-3 cell">
				<div id="testamonials-slider">
					<div class="media-object">
						<div class="media-object-section">
							<img src="http://placehold.it/100" class="float-center img-round"><br><br>
							Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
							tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam,
							quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo
							consequat.
							<br><br>
							<cite>Nick Slegers</cite>
						</div>
					</div>
					<div class="media-object">
						<div class="media-object-section">
							<img src="http://placehold.it/100" class="float-center img-round"><br><br>
							Dit is een faketekst. Alles wat hier staat is slechts om een indruk te geven 
							van het grafische effect van tekst op deze plek. Wat u hier leest is een voorbeeldtekst.
							<br><br>
							<cite>Danny van Os</cite>
						</div>
					</div>
					<div class="media-object">
						<div class="media-object-section">
							<img src="http://placehold.it/100" class="float-center img-round"><br><br>
							Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
							tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam,
							quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo
							consequat. <br><br>
							<cite>Nick Slegers</cite>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	{{-- CONTACT BUTTON --}}
	@mobile
	<div class="hide-for-medium">
		<div class="grid-x grid-padding-x callout callout-custom" style="background-position-x: 88%; background-position-y: 10%">
			<div class="small-9 cell">
				<span style="text-transform: uppercase; font-weight: bold; font-size: 14pt; color: white;">
					Vragen? Neem nu contact op!
				</span>
			</div>
			<div class="small-3 cell">
				<button class="button round ghost large" style="margin-bottom: 0px;">@icon('b-arrow-right')</button>
			</div>
		</div>
	</div>
	@endmobile

	@desktop
		<div class="grid-x grid-padding-x">
			<div class="large-12 cell usps">
				<ul class="menu no-bullet">
					<li><b class="text primary">@icon('b-check')</b> Gegarrandeerde startbewijzen</li>
					<li><b class="text primary">@icon('b-check')</b> Hotel dischtbij start/finish locatie</li>
					<li><b class="text primary">@icon('b-check')</b> Praktische informatie</li>
					<li><span class="text warning">@icon('b-star')@icon('b-star')@icon('b-star')@icon('b-star')@icon('b-star-half')</span> Beoordeling van onze reizen: 8,7/10 &middot; 1302 recensies</li>
				</ul>
			</div>
		</div>
		<div class="callout callout-custom" style="background-position-x: 60%; background-position-y: 37%; margin-bottom: 0px;">
			<div class="grid-container">
				<div class="grid-x grid-padding-x">
					<div class="small-8 cell">
						<span style="text-transform: uppercase; font-weight: bold; font-size: 16pt; color: white;">
							Vragen? stuur ons gerust een berichtje!
						</span>
					</div>
					<div class="small-4 cell">
						<button class="button ghost" style="margin-bottom: 0px;">Contact ons</button>
					</div>
				</div>
			</div>
		</div>
	@enddesktop

	<div class="four-column-footer-contact-form-container">
		<footer class="four-column-footer-contact-form" data-equalizer data-equalize-by-row="true">
			<div class="footer-left hide-for-small-only" data-equalizer-watch>
				<img src="{{ asset('storage/images/layouts/logo.png') }}" style="width: 175px;">
				<ul class="menu">
					<li>ANVR @icon('b-picture')</li>
					<li>SGR @icon('b-picture')</li>
					<li>IATA @icon('b-picture')</li>
					<li>CALA @icon('b-picture')</li>
				</ul>

			</div>
			<div class="footer-center">
				<div class="baseline">
					<h6>Sitemap</h6>
					<ul class="no-bullet">
						<li><a href="#" class="text charcoal">Algemene voorwaarden</a></li>
						<li><a href="#" class="text charcoal">Annulerings voorwaarden</a></li>
						<li><a href="#" class="text charcoal">Basisrechten krachtens Richtlijn</a></li>
						<li><a href="#" class="text charcoal">Cookieverklaring</a></li>
						<li><a href="#" class="text charcoal">Copyright</a></li>
						<li><a href="#" class="text charcoal">Privacy Policy</a></li>
					</ul>
				</div>
				<div class="baseline show-for-large">
					<div class="newsletter">
						<h6>Bestemmingen</h6>
						<ul class="no-bullet">
							<li>Berlijn</li>
							<li>Disneyland® Paris</li>
							<li>Bagan</li>
							<li>Athene</li>
							<li>Myanmar</li>
							<li>Parijs</li>
						</ul>
					</div>
				</div>
			</div>
			<div class="footer-right">
				<div class="baseline">
					<h6>Contact</h6>
					<p>Escudostraat 2</p>
					<p>2991 XV Barendrecht</p>
					<p>010-4971180</p>
					<p>info@loopeizen.nl</p>
					<div class="social">
						<a class="badge secondary">FA</a>
						<a class="badge secondary">IN</a>
						<a class="badge secondary">LN</a>
						<a class="badge secondary">TW</a>
					</div>
				</div>
			</div>
			<section class="copyright">
				Copyright © Loopreizen 2019
			</section>
		</footer>
	</div>

	<script type="text/javascript" src="{{ asset('js/app.js') }}"></script>
	<script type="text/javascript" src="{{ asset('js/slider.js') }}"></script>
	<script type="text/javascript" src="{{ asset('js/readmore.js') }}"></script>
	<script type="text/javascript">
		$('#testamonials-slider').slick({
			speed: 350,
			arrows: true,
			autoPlay:true,
			slidesToShow: 1,
			slidesToScroll: 1,
			dots: true,
		});
	</script>

	@stack('script')

</body>
</html>