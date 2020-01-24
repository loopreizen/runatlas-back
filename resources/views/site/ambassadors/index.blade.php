@extends('site.layouts.app')

@push('style')
	<style type="text/css">
		.hero-wrapper{
			background-image: url({{ asset('storage/images/layouts/ambassador-header.jpg') }});
		}
	</style>
@endpush

@section('body')
<div class="grid-container">

	<div class="grid-x grid-padding-x">
		<div class="auto cell">
			<h1>MEET THE AMBASSADORS</h1>
			<p>Dit is een faketekst.
			Alles wat hier staat is slechts om een indruk te geven van het grafische effect van tekst op deze plek.
			Wat u hier leest is een voorbeeldtekst.
			Deze wordt later vervangen door de uiteindelijke tekst, die nu nog niet bekend is.
			De faketekst is dus een tekst die eigenlijk nergens over gaat.
			Het grappige is, dat mensen deze toch vaak lezen.
			Zelfs als men weet dat het om een faketekst gaat, lezen ze toch door.</p>
		</div>
	</div>

	<div class="grid-x grid-padding-x grid-padding-y">
		<div class="medium-3 cell">
			<img src="{{ asset('/storage/images/ambassadors/selfie_paul.png') }}" class="img-round">
		</div>
		<div class="medium-6 cell">
			<h2><a href="{{ route('site-ambassadors-show', 'ambassador') }}">Paul Zwama</a></h2>
			<p>Dit is een faketekst.
			Alles wat hier staat is slechts om een indruk te geven van het grafische effect van tekst op deze plek.
			Wat u hier leest is een voorbeeldtekst.
			Deze wordt later vervangen door de uiteindelijke tekst, die nu nog niet bekend is.
			De faketekst is dus een tekst die eigenlijk nergens over gaat.
			Het grappige is, dat mensen deze toch vaak lezen.
			Zelfs als men weet dat het om een faketekst gaat, lezen ze toch door.</p>
			<a class="button" href="{{ route('site-ambassadors-show', 'ambassador') }}">Veder lezen</a>
		</div>
	</div>

	<div class="grid-x grid-padding-x grid-padding-y">
		<div class="medium-6 medium-offset-3 cell text-right">
			<h2><a href="{{ route('site-ambassadors-show', 'ambassador') }}">Augusta van Hoogdalem</a></h2>
			<p>Dit is een faketekst.
			Alles wat hier staat is slechts om een indruk te geven van het grafische effect van tekst op deze plek.
			Wat u hier leest is een voorbeeldtekst.
			Deze wordt later vervangen door de uiteindelijke tekst, die nu nog niet bekend is.
			De faketekst is dus een tekst die eigenlijk nergens over gaat.
			Het grappige is, dat mensen deze toch vaak lezen.
			Zelfs als men weet dat het om een faketekst gaat, lezen ze toch door.</p>
			<a class="button" href="{{ route('site-ambassadors-show', 'ambassador') }}">Veder lezen</a>
		</div>
		<div class="medium-3 cell">
			<img src="{{ asset('/storage/images/ambassadors/selfie_augusta.png') }}" class="img-round">
		</div>
	</div>

	<div class="grid-x grid-padding-x grid-padding-y">
		<div class="medium-3 cell">
			<img src="{{ asset('/storage/images/ambassadors/selfie_titus2.png') }}" class="img-round">
		</div>
		<div class="medium-6 cell">
			<h2><a href="{{ route('site-ambassadors-show', 'ambassador') }}">Titus Mulder</a></h2>
			<p>Dit is een faketekst.
			Alles wat hier staat is slechts om een indruk te geven van het grafische effect van tekst op deze plek.
			Wat u hier leest is een voorbeeldtekst.
			Deze wordt later vervangen door de uiteindelijke tekst, die nu nog niet bekend is.
			De faketekst is dus een tekst die eigenlijk nergens over gaat.
			Het grappige is, dat mensen deze toch vaak lezen.
			Zelfs als men weet dat het om een faketekst gaat, lezen ze toch door.</p>
			<a class="button" href="{{ route('site-ambassadors-show', 'ambassador') }}">Veder lezen</a>
		</div>
	</div>

	<div class="grid-x grid-padding-x grid-padding-y">
		<div class="medium-6 medium-offset-3 cell text-right">
			<h2><a href="{{ route('site-ambassadors-show', 'ambassador') }}">Nathalie Sinke</a></h2>
			<p>Dit is een faketekst.
			Alles wat hier staat is slechts om een indruk te geven van het grafische effect van tekst op deze plek.
			Wat u hier leest is een voorbeeldtekst.
			Deze wordt later vervangen door de uiteindelijke tekst, die nu nog niet bekend is.
			De faketekst is dus een tekst die eigenlijk nergens over gaat.
			Het grappige is, dat mensen deze toch vaak lezen.
			Zelfs als men weet dat het om een faketekst gaat, lezen ze toch door.</p>
			<a class="button" href="{{ route('site-ambassadors-show', 'ambassador') }}">Veder lezen</a>
		</div>
		<div class="medium-3 cell">
			<img src="{{ asset('/storage/images/ambassadors/selfie_nathalie.png') }}" class="img-round">
		</div>
	</div>

	<div class="grid-x grid-padding-x grid-padding-y">
		<div class="medium-3 cell">
			<img src="{{ asset('/storage/images/ambassadors/selfie_arjen2.png') }}" class="img-round">
		</div>
		<div class="medium-6 cell">
			<h2><a href="{{ route('site-ambassadors-show', 'ambassador') }}">Arjen van Wifferen</a></h2>
			<p>Dit is een faketekst.
			Alles wat hier staat is slechts om een indruk te geven van het grafische effect van tekst op deze plek.
			Wat u hier leest is een voorbeeldtekst.
			Deze wordt later vervangen door de uiteindelijke tekst, die nu nog niet bekend is.
			De faketekst is dus een tekst die eigenlijk nergens over gaat.
			Het grappige is, dat mensen deze toch vaak lezen.
			Zelfs als men weet dat het om een faketekst gaat, lezen ze toch door.</p>
			<a class="button" href="{{ route('site-ambassadors-show', 'ambassador') }}">Veder lezen</a>
		</div>
	</div>

	<div class="grid-x grid-padding-x grid-padding-y">
		<div class="medium-6 medium-offset-3 cell text-right">
			<h2><a href="{{ route('site-ambassadors-show', 'ambassador') }}">Petra van de Laar</a></h2>
			<p>Dit is een faketekst.
			Alles wat hier staat is slechts om een indruk te geven van het grafische effect van tekst op deze plek.
			Wat u hier leest is een voorbeeldtekst.
			Deze wordt later vervangen door de uiteindelijke tekst, die nu nog niet bekend is.
			De faketekst is dus een tekst die eigenlijk nergens over gaat.
			Het grappige is, dat mensen deze toch vaak lezen.
			Zelfs als men weet dat het om een faketekst gaat, lezen ze toch door.</p>
			<a class="button" href="{{ route('site-ambassadors-show', 'ambassador') }}">Veder lezen</a>
		</div>
		<div class="medium-3 cell">
			<img src="{{ asset('/storage/images/ambassadors/selfie_petra.png') }}" class="img-round">
		</div>
	</div>

</div>
@endsection