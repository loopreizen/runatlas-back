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
</head>
<body>
@IE
	HALLO, JE GEBRUIKT IE
@endIE

	<header class="hero-wrapper">
		{{-- NAVIGATION --}}
		<nav class="title-bar" id="small-head-nav" data-responsive-toggle="head-nav" data-hide-for="medium">
			<div class="title-bar-left">
				<img class="logo" src="{{ asset('/storage/images/layouts/logo.png') }}">
			</div>
			<div class="title-bar-right">
			<button class="menu-icon" type="button" data-toggle="head-nav"></button>
			</div>
		</nav>

		<nav class="top-bar" id="head-nav">
			<div class="top-bar-left">
				<ul class="menu medium-horizontal dropdown menu" data-responsive-menu="accordion medium-dropdown">
					<li class="show-for-medium"><img src="{{ asset('storage/images/layouts/logo.png') }}" style="width: 175px;"></li>
				</ul>
			</div>
			<div class="top-bar-right">
				<ul class="menu medium-horizontal dropdown menu" data-responsive-menu="accordion medium-dropdown background-white">
					<li><a class="button clear" href="#">Over ons</a></li>
					<li><a class="button clear" href="#">Wie zijn wij?</a></li>
					<li><a class="button clear" href="#">Services</a></li>
					<li><a class="button clear" href="#">Disney special</a></li>
					<li class="dropdown">
						<a href="#">NL</a>
						<ul class="menu dropdown">
							<li><a href="#" class="button clear">BE</a></li>
							<li><a href="#" class="button clear">DE</a></li>
						</ul>
					</li>
					<li><input type="search" name="search" placeholder="{{ __('search') }}"></li>
					<li><a class="button" href="#"><strong>@icon('b-call') Bel ons</strong></a></li>
				</ul>
			</div>
		</nav>
		<div class="hero-section">
			<div class="grid-container">
				<div class="grid-y grid-padding-x">
					<section class="hero-section-text">
						<div class="auto cell">
							<h1>Where do you run next ?</h1>
						</div>
					</section>	
					<section class="hero-section-search">
						<div class="auto cell">
							<div class="input-group search-group">
								<span class="input-icon">@icon('b-search')</span>
								<input class="input-group-field" type="text" placeholder="{{ __('search') }}">
								<button class="button warning" type="submit">zoeken</button>
							</div>
						</div>
					</section>
				</div>
			</div>
		</div>

	</header>

	<main id="app">
		@mobile
			<div class="grid-x">
				<div class="auto cell">
					<p class="text-center">
						<small style="font-size: 65%;"><span class="text primary">@icon('b-check')</span> Gegarandeerde startbewijzen</small> 
						<small style="font-size: 65%;"><span class="text primary">@icon('b-check')</span> Hotel bij start/finish locatie</small> <br>
						<small style="font-size: 65%;"><span class="text warning">@icon('b-star')@icon('b-star')@icon('b-star')@icon('b-star')@icon('b-star-half')</span> Beoordeling van onze reizen: 8,7/10 &middot; 1302 recensies</small>
					</p>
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
		@enddesktop

		{{-- CAROUSEL --}}
		<section id="carousel" class="content-section">
			<div class="grid-container" style="padding-top: 50px;">
				@desktop
				<div class="text-center">
					<div class="grid-x grid-padding-x grid-padding-y medium-up-5">
						<div class="cell">
							<span class="big text primary">@icon('ra-map-marker')</span>
							<p class="lead"><strong>KIES JE BESTEMMING</strong></p>
						</div>
						<div class="cell">
							<span class="big text primary">@icon('ra-panel')</span>
							<p class="lead"><strong>STEL JE REIS SAMEN</strong></p>
						</div>
						<div class="cell">
							<span class="big text primary">@icon('ra-run')</span>
							<p class="lead"><strong>LOOP OP DE MOOISTE LOCATIES</strong></p>
						</div>
						<div class="cell">
							<span class="big text primary">@icon('ra-world')</span>
							<p class="lead"><strong>ERVAAR DE OMGEVING</strong></p>
						</div>
						<div class="cell">
							<span class="big text primary">@icon('ra-comment')</span>
							<p class="lead"><strong>DEEL JE MENING MET ANDERE LOPERS</strong></p>
						</div>
					</div>
				</div>
				@enddesktop
				<div class="grid-x grid-padding-x">
					<div class="auto cell">
						<div class="carousel">
							@tripcard
							@endtripcard

							@tripcard
							@endtripcard

							@tripcard
							@endtripcard

							@tripcard
							@endtripcard

							@tripcard
							@endtripcard

							@tripcard
							@endtripcard

							@tripcard
							@endtripcard

							@tripcard
							@endtripcard
						</div>
					</div>
				</div>
			</div>
		</section>

		{{-- STORYTIME --}}

		<section id="storytime" class="content-section">
			{{-- MOBILE --}}
			@mobile
				<div class="callout deep primary" style="margin-bottom: 0px;">
					<div class="grid-x grid-padding-x">
						<div class="small-9 cell">
							<span style="text-transform: uppercase; font-weight: bold; font-size: 14pt; color: white;">
								DOWNLOAD DE LOOPREIZEN APP
							</span>
						</div>
						<div class="small-3 cell">
							<button class="button round ghost large" style="margin-bottom: 0px;">&rarr;</button>
						</div>
					</div>
				</div>

				<img src="http://placehold.it/500X200?text=Look+At+Me!" style="padding-bottom: 50px;">
				<div class="grid-container">
					<div class="grid-x grid-padding-x">
						<div class="auto cell">
							<div class="media-object">
								<div class="media-object-section">
									<h3 class="text primary">STORYTIME</h3>
									<h2>LEES HIER HET VERHAAL VAN JAN DE JONG</h2>
									<p style="font-size: 10pt;">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
									tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam,
									quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo
									consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse
									cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non
									proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
									<button class="button expanded">Verder lezen</button>
								</div>
							</div>
						</div>
					</div>
				</div>
			@endmobile

			{{-- DESKTOP --}}
			@desktop
				<div class="grid-x grid-padding-x" style="padding-bottom: 100px;" data-equalizer data-equalize-by-row="true">
					<div class="large-offset-2 large-4 cell">
						<div class="callout cta deep" data-equalizer-watch>
							<div class="grid-x grid-padding-x">
								<div class="medium-8 cell">
									<div style="font-size: 1.6rem;">
										<strong style="text-transform: uppercase;">Teambuidling & Incentives</strong>
									</div>
								</div>
								<div class="medium-4 cell">
									Meer info <button class="button round ghost" style="margin-bottom: 0px;">@icon('b-arrow-right')</button>
								</div>
							</div>
						</div>
					</div>
					<div class="large-4 cell">
						<div class="callout primary deep" data-equalizer-watch>
							<div class="grid-x grid-padding-x">
								<div class="medium-8 cell">
									<div style="font-size: 2rem; line-height: 1.2;">
										<strong style="text-transform: uppercase;">Ambassadeur worden voor loopreizen?</strong>
									</div>
								</div>
								<div class="medium-4 cell">
									Meer info <button class="button round ghost" style="margin-bottom: 0px;">@icon('b-arrow-right')</button>
								</div>
							</div>

							<div class="clearfix">
								<div class="float-right">
									
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="grid-x grid-padding-x grid-padding-y" style="padding-bottom: 100px;">
					<div class="large-6 cell">
						<img src="http://placehold.it/700X400">
					</div>
					<div class="large-4 cell">
						<h3 class="text primary">STORYTIME</h3>
						<h2>LEES HIER HET VERHAAL VAN JAN DE JONG</h2>
						<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
						tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam,
						quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo
						consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse
						cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non
						proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
						<button class="button">Verder lezen</button>
					</div>
				</div>

				<div class="grid-x grid-padding-x">
					<div class="large-offset-2 large-10 cell">
						<h4 style="text-transform: uppercase;">Goed voorbereid</h4>
						<h4 style="text-transform: uppercase;">met onze hardlooptips</h4>
					</div>
				</div>
				<div class="grid-x grid-padding-x" style="padding-bottom: 100px;">
					<div class="large-offset-2 large-8 cell">
						<div class="grid-x grid-padding-x large-up-3">
							<div class="auto cell">
								<img src="http://placehold.it/400x250?text=Looptip1">
								Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
								tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam,
								quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo
								consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse
								cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non
								proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
							</div>
							<div class="auto cell">
								<img src="http://placehold.it/400x250?text=Looptip2">
								Dit is een faketekst.
								Alles wat hier staat is slechts om een indruk te geven van het grafische effect van tekst op deze plek.
								Wat u hier leest is een voorbeeldtekst.
								Deze wordt later vervangen door de uiteindelijke tekst, die nu nog niet bekend is.
								De faketekst is dus een tekst die eigenlijk nergens over gaat.
								Het grappige is, dat mensen deze toch vaak lezen.
								Zelfs als men weet dat het om een faketekst gaat, lezen ze toch door.
							</div>
							<div class="auto cell">
								<img src="http://placehold.it/400x250?text=Looptip3">
								Dit is een faketekst.
								Alles wat hier staat is slechts om een indruk te geven van het grafische effect van tekst op deze plek.
								Wat u hier leest is een voorbeeldtekst.
								Deze wordt later vervangen door de uiteindelijke tekst, die nu nog niet bekend is.
								De faketekst is dus een tekst die eigenlijk nergens over gaat.
								Het grappige is, dat mensen deze toch vaak lezen.
								Zelfs als men weet dat het om een faketekst gaat, lezen ze toch door.
							</div>
						</div>
					</div>
					<div class="large-1 cell">
						<div class="media-object">
							<div class="media-object-section" style="padding-top: 50px;">
								<button class="button charcoal clear"><strong>bekijk meer @icon('b-arrow-right')</strong></button>
							</div>
						</div>
					</div>
				</div>
			@enddesktop

		</section>

		{{-- MEET THE AMBASSADOR --}}
		<section class="content-section">
			@mobile
			<div class="callout deep cta" style="margin-bottom: 0px;">
				<div class="grid-x grid-padding-x">
					<div class="small-9 cell">
						<span style="text-transform: uppercase; font-weight: bold; font-size: 14pt; color: white;">
							BEKIJK ONZE GROEPSREIZEN
						</span>
					</div>
					<div class="small-3 cell">
						<button class="button round ghost large" style="margin-bottom: 0px;">&rarr;</button>
					</div>
				</div>
			</div>

			<img src="http://placehold.it/500X200?text=Look+At+Me!" style="padding-bottom: 50px;">
			<div class="grid-container">
				<div class="grid-x grid-padding-x">
					<div class="auto cell">
						<div class="media-object">
							<div class="media-object-section">
								<h3 class="text primary">ONTMOET DE AMBASSADEUR</h3>
								<h2>JOËLLE BATENS</h2>
								<p style="font-size: 10pt;">
									Dit is een faketekst.
									Alles wat hier staat is slechts om een indruk te geven van het grafische effect van tekst op deze plek.
									Wat u hier leest is een voorbeeldtekst.
									Deze wordt later vervangen door de uiteindelijke tekst, die nu nog niet bekend is.
									De faketekst is dus een tekst die eigenlijk nergens over gaat.
									Het grappige is, dat mensen deze toch vaak lezen.
									Zelfs als men weet dat het om een faketekst gaat, lezen ze toch door.
								</p>
								<button class="button expanded">Verder lezen</button>
							</div>
						</div>
					</div>
				</div>
			</div>
			@endmobile

			@desktop
				<div class="grid-x grid-padding-x" style="padding-bottom: 100px;" data-equalizer data-equalize-by-row="true">
					<div class="large-offset-2 large-4 cell">
						<div class="callout cta deep" data-equalizer-watch>
							<div class="grid-x grid-padding-x">
								<div class="medium-8 cell">
									<div style="font-size: 1.6rem;">
										<strong style="text-transform: uppercase;">Download nu de gratis loopreizen app</strong>
									</div>
								</div>
								<div class="medium-4 cell">
									Meer info <button class="button round ghost" style="margin-bottom: 0px;">@icon('b-arrow-right')</button>
								</div>
							</div>
						</div>
					</div>
					<div class="large-4 cell">
						<div class="callout primary deep" data-equalizer-watch>
							<div class="grid-x grid-padding-x">
								<div class="medium-8 cell">
									<div style="font-size: 2rem; line-height: 1.2;">
										<strong style="text-transform: uppercase;">Liever samen met andere op reis?</strong>
									</div>
								</div>
								<div class="medium-4 cell">
									Meer info <button class="button round ghost" style="margin-bottom: 0px;">@icon('b-arrow-right')</button>
								</div>
							</div>

							<div class="clearfix">
								<div class="float-right">
									
								</div>
							</div>
						</div>
					</div>
				</div>

			@enddesktop
		</section>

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

		{{-- MEET THE AMBASSADOR --}}
		@desktop 
			<div class="grid-container" style="padding-top: 100px;">
				<div class="grid-x grid-padding-x">
					<div class="auto cell">
						<img src="http://placehold.it/500?text=Look+At+Me!" class="img-round">
					</div>
			
					<div class="auto cell">
						<div class="media-object">
							<div class="media-object-section">
								<h3 class="text primary">ONTMOET DE AMBASSADEUR</h3>
								<h2>JOËLLE BATENS</h2>
								<p style="font-size: 10pt;">
									Dit is een faketekst.
									Alles wat hier staat is slechts om een indruk te geven van het grafische effect van tekst op deze plek.
									Wat u hier leest is een voorbeeldtekst.
									Deze wordt later vervangen door de uiteindelijke tekst, die nu nog niet bekend is.
									De faketekst is dus een tekst die eigenlijk nergens over gaat.
									Het grappige is, dat mensen deze toch vaak lezen.
									Zelfs als men weet dat het om een faketekst gaat, lezen ze toch door.
								</p>
								<button class="button">Verder lezen</button>
							</div>
						</div>
					</div>
				</div>
			</div>
		@enddesktop

		{{-- GLOBE --}}
		<section id="globe" class="content-section" style="padding: 100px 0;">
			@mobile
			<div class="grid-container">
				<div class="grid-x grid-padding-x">
					<div class="auto cell">
						<h3>Waar ter wereld ligt uw volgende uitdaging?</h3>
						<img src="http://placehold.it/700?text=Globe">
						<button class="button warning expanded">Alle bestemmingen (34)</button>
					</div>
				</div>
			</div>
			@endmobile

			@desktop
			<div class="grid-container">
				<div class="grid-x grid-padding-x">
					<div class="large-5 cell">
						<div class="stat">
							<strong style="text-transform: uppercase;">
								Waar ter wereld ligt uw volgende uitdaging?
							</strong>
						</div>
						<br>
						<p>
							Loopreizen.nl ontzorgt u in alles wat er komt kijken bij de voorbereiding op deelname aan het buitenlands evenement
						</p>
						<button class="button warning">Alle bestemmingen (34)</button>
					</div>
					<div class="large-7 cell">
						<img src="http://placehold.it/1000x500?text=Globe">
					</div>
				</div>
			</div>
			@enddesktop
		</section>

		{{-- Blog --}}
		@mobile
		<section id="blog" class="content-section">
			<img src="http://placehold.it/500X300?text=The+Blog!" style="padding-bottom: 50px;">
			<div class="grid-container">
				<div class="grid-x grid-padding-x">
					<div class="auto cell">
						<div class="media-object">
							<div class="media-object-section">
								<h3 class="text primary">BLOG</h3>
								<h2>HIER KOMT DE TITEL VAN DE BLOG</h2>
								<p style="font-size: 10pt;">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
								tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam,
								quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo
								consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse
								cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non
								proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
								<button class="button expanded">Verder lezen</button>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		@endmobile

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
					<button class="button round ghost large" style="margin-bottom: 0px;">&rarr;</button>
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
	</main>

	{{-- FOOTER --}}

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

{{--     <script src="https://use.typekit.net/qua2som.js" type="application/javascript"></script>
    <script>try{Typekit.load();}catch(e){}</script> --}}
	<script type="text/javascript" src="{{ asset('js/app.js') }}"></script>
	<script type="text/javascript" src="{{ asset('js/slider.js') }}"></script>
	<script type="text/javascript">
		$('.carousel').slick({
			speed: 350,
			arrows: false,
			centerMode: true,
			slidesToShow: 3,
			centerpadding: '40px',
			responsive: [
				{
					// Medium
					breakpoint: 1024,
					settings: {
						centerMode: true,
						slidesToShow: 3,
					}
				},
				{
					// Small
					breakpoint: 640,
					settings: {
						centerMode: true,
						dots: false,
						slidesToShow: 1,
						centerpadding: '30px',
					}
				}
			]
		});

		$('#testamonials-slider').slick({
			speed: 350,
			arrows: false,
			autoPlay:true,
			slidesToShow: 1,
			slidesToScroll: 1,
			dots: true,
		});
	</script>

</body>
</html>