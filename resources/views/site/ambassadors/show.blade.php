@extends('site.layouts.app')

@push('style')
	<style type="text/css">
		.hero-wrapper{
			background-image: url({{ asset('/storage/images/ambassadors/ambassador_header_nathalie2.jpg') }});
		}
	</style>
@endpush

@section('body')
<div class="grid-container">
	<div class="grid-x grid-padding-x">
		<div class="auto cell">

			<h4 style="margin-bottom: 0px;" class="text primary">MEET</h4>
			<h1 style="margin-bottom: 0px;">NATHALIE</h1>
			<h4 class="subheader">Van een snelle 5 kilometer tot een 78 Kilometer Rundisney Challenge in een prinsessenjurk</h4>
			<p class="lead">
				Ik ben Natalie Sinke, 45 jaar, Project Assistant & QA Coördinator op een scheepswerf, Team Coördinator van ASICS FrontRunner Benelux en eigenaar van RunningLife NL.
			</p>
			<p>
				Niet verrassend dat hardlopen een van mijn grootste passies is! 
				Ik loop alle afstanden van 3 km tot de marathon. Meestal doe ik dat op de weg, maar ook een mooie trailrun kan ik zeker waarderen. 
				De ene keer loop ik om voor mezelf een goede prestatie neer te zetten, de andere keer geniet ik juist van de beleving van een wedstrijd en 
				trek ik bijvoorbeeld een prinsessenjurk aan om een RunDisney event te lopen (en tussendoor tig stops te maken om met de Disney-figuren op de foto te gaan); 
				heerlijk die afwisseling!
			</p>

			<h3>Hoe het ooit begon</h3>
			<p>
				Hardlopen is mij letterlijk met de paplepel ingegoten. 
				Mijn ouders (allebei atleet) namen mij met 10 weken oud al mee naar de atletiekbaan en mijn eerste prestatieloopje liep ik toen ik 4 jaar was. 
				Ik groeide op met atletiek en triathlon totdat ik in de puberteit knieklachten kreeg en uiteindelijk moest stoppen met hardlopen. 
				In de jaren die volgden had ik krukken nodig om überhaupt te kunnen lopen. Ik kon vrij weinig doen en werd flink zwaarder. 
				Vele jaren laten kwam ik via medisch fitness van mijn knieproblemen af raakte. 
				Ik raakte in totaal 47 kilo kwijt en was uiteindelijk dagelijks in de sportschool te vinden om les te geven of te trainen.
			</p>

			<div class="grid-x grid-padding-x" data-sticky-container>
				<div class="large-8 cell" id="foo">
					<h3>Ver van mijn bed show</h3>
					<p>
						Ik train zelf graag en word daarin begeleid door twee personal trainers Robert Lathouwers en Michel Labeur; zij helpen me sterker te worden, mezelf te verbeteren en als ik blessures heb om daarvan te herstellen. Daarnaast geef ik zelf looptrainingen en clinics vanuit mijn eigen bedrijfje RunningLife NL; superleuk om mijn passie en kennis te kunnen delen met anderen!
						Sinds 2,5 jaar maak ik deel uit van het supertoffe ASICS FrontRunner Benelux team, allemaal enthousiastelingen die op een eigen unieke manier met hun sportpassie bezig zijn en andere motiveren om lekker te bewegen. Ik ben Team Coördinator van het team en pak ik veel van de organisatorische zaken voor het team op waarbij ik nauw samenwerk met de Community Manager. Mede door dit wereldwijde team heb ik superleuke mensen over de hele wereld leren kennen en kan ik op mooie plekken hardlopen.
						Hardlopen is zo’n belangrijk onderdeel van mijn leven geworden dat ik bijna zou vergeten dat ik 4 dagen per week ook nog een supergave job heb als Project Assistant/Quality Assurance Coördinator  op een scheepswerf waar ik het ene moment werk aan een marineschip, het andere bezig ben voor een superluxe megajacht en me ook nog bezig hou met het Bedrijfshandboek. Relaxen doe ik graag met mijn ouders, vrienden en mijn twee lieve perzische kittens Minnie en Balou die nu 8 maanden oud zijn.
					</p>

					<h3>Disney Dreams</h3>
					<p style="">
						Een andere passie van mij is Disney. En wat is er dan mooier dan lopen in de magische wereld van Disney? 
						Ik liep inmiddels 3x in Disneyland Parijs en sinds begin dit jaar mag ik ook mijn ultieme hardloopdroom de Dopey Challenge in Disney World “afvinken”. 
						Daar loop je in 4 dagen een 5K, 10K, halve marathon en hele marathon. Dwars 
						<img style="float:left; margin: 5px 15px 5px 0;" src="{{ asset('/storage/images/ambassadors/nathalie_splash3.jpg') }}" class="thumbnail">
						door alle Disney parken in Orlando (zelfs onder het prachtige verlichte kasteel!) en met talloze mogelijkheden om met allerlei Disney-figuren op de foto te gaan. Het was een heel roerige en emotionele reis, maar de loopervaring was waanzinnig gaaf. En ja, ik ga de Dopey Challenge absoluut nog eens doen: hopelijk al snel, maar in ieder geval in 2023 wanneer de 10e editie van de Dopey Challenge gehouden wordt. Afgelopen september liep ik de 36K Challenge in Disneyland Parijs waardoor ik daar de prachtige Castle2Chateau medaille in ontvangst mocht nemen (voor het lopen van minimaal een RunDisney halve marathon in Amerika en Parijs). En stiekem droom ik al weer over een andere Challenge in DisneyWorld Orlando…
					</p>

					<h3>Avonturen</h3>
					<p>Ik prijs mezelf een enorme bofkont dat ik al op zoveel schitterende plekken heb mogen hardlopen. En dat blijf ik ook doe; natuurlijk niet alleen maar Disney runs, ik heb nog een aantal supergave ludieke bestemmingen op mijn wishlist staan. Wanneer ik ze kan gaan lopen, nog geen idee, maar deze prachtige plekken wil ik heel graag nog eens bezoeken voor een looptrip: Stockholm, Berlijn, Barcelona, IJsland, Moskou, Athene, Rome, Dubai, Los Angels, Las Vegas om er zomaar eens een paar te noemen… Ik kan nu al niet wachten!</p>

					<p>Nieuwsgierig geworden naar al mijn loopavonturen? Volg mij via instagram @glamrunner. Je mag me altijd vragen stellen over lopen, loopreizen, RunDisney en trainingen.</p>

					<p>Hopelijk krijgen we binnenkort de kans om nader kennis te maken tijdens een van de supertoffe trips van Loopreizen!</p>

					<a class="text primary">link naar haar website</a>
				</div>
				<div class="large-4 cell">
					<div class="sticky"  data-margin-top="1" data-anchor="foo">
						<div class="thumbnail">
							<img src="{{ asset('/storage/images/ambassadors/nathalie_splash2.jpg') }}">
						</div>
						<div class="thumbnail">
							<img src="{{ asset('/storage/images/ambassadors/nathalie_splash.png') }}">
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection
