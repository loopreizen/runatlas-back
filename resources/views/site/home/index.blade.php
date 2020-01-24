@extends('site.layouts.intro')

@section('body')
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
				<div class="text-center" style="padding-bottom: 50px;">
					<div class="grid-x grid-padding-x grid-padding-y medium-up-5">
						<div class="cell">
							<span class="big text primary">@icon('ra-map-marker')</span>
							<p class="lead"><strong>{{ strtoupper(__('pick your destination')) }}</strong></p>
						</div>
						<div class="cell">
							<span class="big text primary">@icon('ra-panel')</span>
							<p class="lead"><strong>{{ strtoupper(__('customize your trip')) }}</strong></p>
						</div>
						<div class="cell">
							<span class="big text primary">@icon('ra-run')</span>
							<p class="lead"><strong>{{ strtoupper(__('run the most beautyful locations')) }}</strong></p>
						</div>
						<div class="cell">
							<span class="big text primary">@icon('ra-world')</span>
							<p class="lead"><strong>{{ strtoupper(__('explore the surroundings')) }}</strong></p>
						</div>
						<div class="cell">
							<span class="big text primary">@icon('ra-comment')</span>
							<p class="lead"><strong>{{ strtoupper(__('share your experiences with others')) }}</strong></p>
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
							<button class="button round ghost large" style="margin-bottom: 0px;">@icon('b-arrow-right')</button>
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
									<button class="button expanded">{{ ucfirst(__('read more')) }}</button>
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
						<img src="http://placehold.it/1050X600">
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
						<button class="button">{{ ucfirst(__('read more')) }}</button>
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
						<button class="button round ghost large" style="margin-bottom: 0px;">@icon('b-arrow-right')</button>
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
								<a href="{{ route('site-ambassadors-home') }}" class="button expanded">{{ ucfirst(__('read more')) }}</a>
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
								<a href="{{ route('site-ambassadors-home') }}" class="button expanded">{{ ucfirst(__('read more')) }}</a>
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
								<button class="button expanded">{{ ucfirst(__('read more')) }}</button>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		@endmobile


@endsection

@push('script')
	<script type="text/javascript">
			$('.carousel').slick({
				speed: 350,
				arrows: true,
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
	</script>
@endpush