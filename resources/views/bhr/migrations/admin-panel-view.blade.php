<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>GEMS Admin panel migration file</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        .is-active, .is-active:active, .is-active:focus { background-color: #00ADEF; color: white; }
    </style>
</head>
<body>
    <main class="grid-x grid-padding-x">
        <div class="cell small-10">
            <div class="grid-container">
                <div class="grid-x grid-padding-x grid-padding-y">
                    <div class="cell auto">
                        <h1>GEMS Admin panel migration file</h1>
                        <p class="lead">
                            Deze migratie file is voor het overzetten van data voor de admin panel van GEMS. 
                            Alle evenementen die in de eerste migratie bestand staan zijn hier ook aanwezig, 
                            maar nu ligt de focus vooral op de concrete data van de producten en diensten.
                            <br>
                            De evenementen zijn nog wel gesorteerd op bestemming naam waar alle evenementen zich onder bevinden.
                        </p>

                        @foreach ($destinations as $destination)
                        <div class="grid-x grid-padding-x">

                            <div class="cell auto">
                                <div id="{{ $destination->cleanname }}" data-magellan-target="{{ $destination->cleanname }}" style="padding: 50px 0px 100px 0px;">
                                    <h1 class="type-sidelines soft"><span>{{ $destination->name }}</span></h1>
                                        @foreach ($events[$destination->name] as $event_date => $arrangement_collection)
                                            @php
                                                $arrangement = $arrangement_collection->first();
                                            @endphp
                                            @if(is_null($arrangement))
                                                @php
                                                    continue;
                                                @endphp
                                            @endif
                                                <div id="{{ $destination->cleanname.$event_date }}" data-magellan-target="{{ $destination->cleanname.$event_date }}">
                                                    <div style="margin: 20px 0px 100px 0px;">
                                                        <h4 class="type-sidelines soft"><span class="h4 text-primary">{!! $arrangement->departure_date . " &rarr; " . $arrangement->homecoming_date !!}</span></h4>
                                                        <p>Hoofd informatie waar ook de koppeling met de backend plaats vindt. Deze gegevens worden ingevuld in "settings"</p>
                                                        <table>
                                                            <thead>
                                                                <tr>
                                                                    <th>Setting naam</th>
                                                                    <th>Inhoud</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>Start datum</td>
                                                                    <td>{{ cpdate($arrangement->departure_date)->format('d/m/Y') }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Eind datum</td>
                                                                    <td>{{ cpdate($arrangement->homecoming_date)->format('d/m/Y') }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Boeking slug</td>
                                                                    <td>{{ Str::kebab($arrangement->destination->name." event") }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>SGR Fee</td>
                                                                    <td>&euro; 5</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Calamiteiten fonds</td>
                                                                    <td>&euro; 2,50</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Verzekerings fee</td>
                                                                    <td>35 %</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Kamer types</td>
                                                                    <td>Single room, Double room [, Triple room indien nodig]</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>T-shirt maten</td>
                                                                    <td>XS, S, M, L, Xl, XXL</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    <div style="margin: 20px 0px 100px 0px;">
                                                        <h4 class="h5 text-prima">Merchants</h4>
                                                        <div class="callout">
                                                            Deze moeten gekoppeld worden aan het evenement. Dit kan je doen door naar merchants overzicht te gaan en te klikken op "existing merchants". <br>
                                                            Daar vink je loopreizen.nl, .be en globalrunning.de en .com aan en vervolgens op connect knop te klikken.
                                                        </div>
                                                    </div>
                                                    <div style="margin: 20px 0px 100px 0px;">
                                                        <h4 class="h5 text-primary">Bibs</h4>
                                                        <p>Gegevens voor het startbewijs van dit evenement</p>
                                                        @foreach ($arrangement_collection as $bib)
                                                        @if(is_null($bib))
                                                            @php
                                                                continue;
                                                            @endphp
                                                        @endif
                                                        <table>
                                                            <thead>
                                                                <tr>
                                                                    <th class="text-primary">{{ $bib->name }}</th>
                                                                    <th>Inhoud</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>Evenement naam</td>
                                                                    <td>
                                                                        {{ $bib->name }}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Afstand</td>
                                                                    <td>{{ $bib->distance->length }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Maximum afstand</td>
                                                                    <td>42.2</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Startbewijs prijs</td>
                                                                    <td>&euro; {{ $bib->price }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Evenement datum</td>
                                                                    <td>{{ cpdate($bib->event_date)->format('d-m-Y') }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Interne notities</td>
                                                                    <td><em>leeg.</em></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Externe tekst</td>
                                                                    <td><em>leeg.</em></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Allotment</td>
                                                                    <td><em>Geen idee, Misschien dat Rene dat weet?</em></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                        @endforeach
                                                    </div>
                                                    <div style="margin: 20px 0px 100px 0px;">
                                                        <h4 class="h5 text-primary">Hotels</h4>
                                                        <p>De hotels die bij het evenemenet verkocht worden.</p>
                                                        @foreach ($arrangement->hotels as $hotel)
                                                        <table>
                                                            <thead>
                                                                <tr>
                                                                    <th class="text-primary">{{ $hotel->name }}</th>
                                                                    <th>Inhoud</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>Naam</td>
                                                                    <td>{!! $hotel->name !!}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Sterren</td>
                                                                    <td>{!! $hotel->stars !!}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Foto 1</td>
                                                                    <td>{!! $hotel->stars !!}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Foto 2</td>
                                                                    <td>{!! $hotel->stars !!}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Max pax per kamer</td>
                                                                    <td>2 (verschilt weer per hotel.)</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Disney hotel?</td>
                                                                    <td><em>uit laten staan</em></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Adres</td>
                                                                    <td>{{ $hotel->address }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Interne notities</td>
                                                                    <td><em>leeg.</em></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Externe tekst</td>
                                                                    <td><em>leeg.</em></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Allotment</td>
                                                                    <td><em>Geen idee, Misschien dat Rene dat weet?</em></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Prijzen</td>
                                                                    <td>
                                                                        <h5 class="h5 text-alert">LET OP, DIT ZIJN PAKKET PRIJZEN!!</h5>
                                                                        <p class="lead text-alert">Dit moet gedeeld worden door het aantal nachten van het evenement in de admin panel.</p>
                                                                        <table>
                                                                            <thead>
                                                                                <tr>
                                                                                    <th>Aantal kamers</th>
                                                                                    <th>Prijs + Marge p.p.p.n.</th>
                                                                                    {{-- <th>Prijs zonder marge</th>
                                                                                    <th>Marge</th> --}}
                                                                                    <th>Éénpersoonskamer toeslag p.p.p.n.</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td><em>Geen idee.. Rene?</em></td>
                                                                                    <td>&euro; {{ price([($hotel->package->price / $arrangement->duration), ($hotel->package->profit / $arrangement->duration)], true) }}</td>
                                                                                    <td>&euro; {{ price([($hotel->package->single_room_fee / $arrangement->duration)], true) }}</td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                        @endforeach
                                                    </div>
                                                    <div style="margin: 20px 0px 100px 0px;">
                                                        <h4 class="h4 text-primary">Extra's</h4>
                                                        <p>Extra zijn nu nog niet aanwezig. Maar hier kunnen we alvast een pasta party en t-shirt aan toevoegen.</p>
                                                        <h6 class="h6 text-primary">Pasta party</h6>
                                                        <table>
                                                            <thead>
                                                                <tr>
                                                                    <th>Veld naam</th>
                                                                    <th>Inhoud</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>Naam</td>
                                                                    <td>Pasta party</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Beschrijving</td>
                                                                    <td>Pasta party de avond voor het evenement</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Prijs</td>
                                                                    <td>&euro; 20</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Datum</td>
                                                                    <td>{{ cpdate($arrangement->event_date)->subDays(1)->format('d-m-Y') }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Gerelateerd aan</td>
                                                                    <td>Startbewijs</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Informatie icoon</td>
                                                                    <td><em>Geen idee.. Marc?</em></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Interne notities</td>
                                                                    <td>
                                                                        <em>Voorlopig leeg laten.</em>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Externe tekst</td>
                                                                    <td>
                                                                        <em>Voorlopig leeg laten.</em>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Allotment</td>
                                                                    <td>
                                                                        <em>mag op 99999</em>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                        <h6 class="h6 text-primary">T-shirt</h6>
                                                        <table>
                                                            <thead>
                                                                <tr>
                                                                    <th>Veld naam</th>
                                                                    <th>Inhoud</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>Naam</td>
                                                                    <td>T-shirt</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Beschrijving</td>
                                                                    <td>T-shirt als aandenken aan het evenement</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Prijs</td>
                                                                    <td>&euro; 35</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Datum</td>
                                                                    <td>{{ cpdate($arrangement->event_date)->format('d-m-Y') }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Gerelateerd aan</td>
                                                                    <td>Startbewijs</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Informatie icoon</td>
                                                                    <td><em>Geen idee.. Marc?</em></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Interne notities</td>
                                                                    <td>
                                                                        <em>Voorlopig leeg laten.</em>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Externe tekst</td>
                                                                    <td>
                                                                        <em>Voorlopig leeg laten.</em>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Allotment</td>
                                                                    <td>
                                                                        <em>mag op 99999</em>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    <div style="margin: 20px 0px 100px 0px;">
                                                        <h4 class="h4 text-primary">Verzekeringen</h4>
                                                        <p>Verzekeringen hoeven maar een keer ingevuld te worden.. Maar ter controle kan onderstaande tabel worden gebruikt.</p>
                                                        <h6 class="h6 text-primary">Reisverzekering</h6>
                                                        <table>
                                                            <thead>
                                                                <tr>
                                                                    <th>Veld naam</th>
                                                                    <th>Inhoud</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>Naam</td>
                                                                    <td>Reis verzekering</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Standaard aan</td>
                                                                    <td><em>Nee</em></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Prijs type</td>
                                                                    <td>"Fixed fee per day"</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Prijs</td>
                                                                    <td>&euro; 7,50</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Configuratie</td>
                                                                    <td>"This insurance can be purchased individually"</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Informatie icoon</td>
                                                                    <td><em>Geen idee.. Marc?</em></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Interne notities</td>
                                                                    <td>
                                                                        <em>Voorlopig leeg laten.</em>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Externe tekst</td>
                                                                    <td>
                                                                        <em>Voorlopig leeg laten.</em>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Allotment</td>
                                                                    <td>
                                                                        <em>mag op 99999</em>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                        <h6 class="h6 text-primary">Annuleringsverzekering</h6>
                                                        <table>
                                                            <thead>
                                                                <tr>
                                                                    <th>Veld naam</th>
                                                                    <th>Inhoud</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>Naam</td>
                                                                    <td>Annuleringsverzekering</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Standaard aan</td>
                                                                    <td><em>Nee</em></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Prijs type</td>
                                                                    <td>"Percentage over total order amount per individual"</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Percentage</td>
                                                                    <td>5,5 %</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Configuratie</td>
                                                                    <td>"This insurance can be purchased individually "</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Informatie icoon</td>
                                                                    <td><em>Geen idee.. Marc?</em></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Interne notities</td>
                                                                    <td>
                                                                        <em>Voorlopig leeg laten.</em>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Externe tekst</td>
                                                                    <td>
                                                                        <em>Voorlopig leeg laten.</em>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Allotment</td>
                                                                    <td>
                                                                        <em>mag op 99999</em>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                        <h6 class="h6 text-primary">Blessure verzekering</h6>
                                                        <table>
                                                            <thead>
                                                                <tr>
                                                                    <th>Veld naam</th>
                                                                    <th>Inhoud</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>Naam</td>
                                                                    <td>Blessure verzekering</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Standaard aan</td>
                                                                    <td><em>Nee</em></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Prijs type</td>
                                                                    <td>"Percentage over total order amount per individual"</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Percentage</td>
                                                                    <td>1 %</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Configuratie</td>
                                                                    <td>"The price is calculated over another insurance"</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Over welke verzekering?</td>
                                                                    <td>Annuleringsverzekering</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Informatie icoon</td>
                                                                    <td><em>Geen idee.. Marc?</em></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Interne notities</td>
                                                                    <td>
                                                                        <em>Voorlopig leeg laten.</em>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Externe tekst</td>
                                                                    <td>
                                                                        <em>Voorlopig leeg laten.</em>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Allotment</td>
                                                                    <td>
                                                                        <em>mag op 99999</em>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    <div style="margin: 20px 0px 100px 0px;">
                                                        @if (!$arrangement->airports->isEmpty())
                                                        <h4 class="h4 text-primary">Vluchten</h4>
                                                        @foreach ($arrangement->airports as $airport)
                                                        <table>
                                                            <thead>
                                                                <tr>
                                                                    <th class="text-primary">{{ $airport->name }}</th>
                                                                    <th>Inhoud</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>Vlucht retour</td>
                                                                    <td>
                                                                        <table>
                                                                            <thead>
                                                                                <tr>
                                                                                    <th class="text-primary">{{ $airport->package->base_haven }} &rarr; {{ $airport->package->foreign_haven }}</th>
                                                                                    <th>Inhoud</th>
                                                                                    <th></th>
                                                                                    <th></th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td>Vlucht nummer</td>
                                                                                    <td>{{ $airport->package->departure_flight_number ?? "geen vlucht nummer ingevoerd!!" }}</td>
                                                                                    <td></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>Luchthaven</td>
                                                                                    <td>{{ $airport->name }}</td>
                                                                                    <td></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>Carrier</td>
                                                                                    <td>{{ $airport->package->organizer }}</td>
                                                                                    <td></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>Vertrek heen reis luchthaven</td>
                                                                                    <td>{{ $airport->package->base_haven }}</td>
                                                                                    <td></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>Vertrek heen reis datum</td>
                                                                                    <td>{{ cpdate($airport->package->departure_from_date)->format('d-m-Y') }}</td>
                                                                                    <td></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>Vertrek heen reis tijd</td>
                                                                                    <td>{{ cpdate($airport->package->departure_from_date)->format('H:i') }}</td>
                                                                                    <td></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>Aankomst heen reis luchthaven</td>
                                                                                    <td>{{ $airport->package->foreign_haven }}</td>
                                                                                    <td></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>Aankomst heen reis datum</td>
                                                                                    <td>{{ cpdate($airport->package->departure_till_date)->format('d-m-Y') }}</td>
                                                                                    <td></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>Aankomst heen reis tijd</td>
                                                                                    <td>{{ cpdate($airport->package->departure_till_date)->format('H:i') }}</td>
                                                                                    <td></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>Economy stoelen</td>
                                                                                    <td>"aanvinken"</td>
                                                                                    <td><em>Aantal tickets.. Rene?</em></td>
                                                                                    <td>{{-- &euro; {{ $airport->package->price }} (delen door 2) <em>Prijzen zijn eigenlijk alleen maar retour..</em> --}}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>Comfort stoelen</td>
                                                                                    <td>"niet aanvinken, tenzij we ze hebben"</td>
                                                                                    <td></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>Business stoelen</td>
                                                                                    <td>"niet aanvinken, tenzij we ze hebben"</td>
                                                                                    <td></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                        <table>
                                                                            <thead>
                                                                                <tr>
                                                                                    <th class="text-primary">{{ $airport->package->foreign_haven }} &rarr; {{ $airport->package->base_haven }}</th>
                                                                                    <th>Inhoud</th>
                                                                                    <th></th>
                                                                                    <th></th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td>Vlucht nummer</td>
                                                                                    <td>{{ $airport->package->homecoming_flight_number ?? "geen vlucht nummer ingevoerd!!" }}</td>
                                                                                    <td></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>Luchthaven</td>
                                                                                    <td>{{ $airport->name }}</td>
                                                                                    <td></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>Carrier</td>
                                                                                    <td>{{ $airport->package->organizer }}</td>
                                                                                    <td></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>Vertrek terug reis luchthaven</td>
                                                                                    <td>{{ $airport->package->foreign_haven }}</td>
                                                                                    <td></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>Vertrek terug reis datum</td>
                                                                                    <td>{{ cpdate($airport->package->homecoming_from_date)->format('d-m-Y') }}</td>
                                                                                    <td></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>Vertrek terug reis tijd</td>
                                                                                    <td>{{ cpdate($airport->package->homecoming_from_date)->format('H:i') }}</td>
                                                                                    <td></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>Aankomst terug reis luchthaven</td>
                                                                                    <td>{{ $airport->package->base_haven }}</td>
                                                                                    <td></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>Aankomst terug reis datum</td>
                                                                                    <td>{{ cpdate($airport->package->homecoming_till_date)->format('d-m-Y') }}</td>
                                                                                    <td></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>Aankomst terug reis tijd</td>
                                                                                    <td>{{ cpdate($airport->package->homecoming_till_date)->format('H:i') }}</td>
                                                                                    <td></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>Economy stoelen</td>
                                                                                    <td>"aanvinken"</td>
                                                                                    <td><em>Aantal tickets.. Rene?</em></td>
                                                                                    <td>{{-- &euro; {{ $airport->package->price }} (delen door 2) <em>Prijzen zijn eigenlijk alleen maar retour..</em> --}}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>Comfort stoelen</td>
                                                                                    <td>"niet aanvinken, tenzij we ze hebben"</td>
                                                                                    <td></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>Business stoelen</td>
                                                                                    <td>"niet aanvinken, tenzij we ze hebben"</td>
                                                                                    <td></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                {{-- <tr>
                                                                                    <td>{{ $airport->name }}</td>
                                                                                    <td>{{ $airport->package->organizer }} ({{ $airport->package->bas_supplier }})</td>
                                                                                    <td>{!! $airport->package->transfer_included ? 'INCLUSIEF' : '&euro; ' . price($airport->package->transfer_price, true) !!}</td>
                                                                                    <td>&euro; {{ $airport->package->price }},-</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>{{ $airport->package->departure_flight_number ?? "NO FLIGHTNUMBER GIVEN" }}</td>
                                                                                    <td>{{ $airport->package->base_haven }}: {{ cpdate($airport->package->departure_from_date)->format('d/m/Y g:i a') }}</td>
                                                                                    <td>{{ $airport->package->foreign_haven }}: {{ cpdate($airport->package->departure_till_date)->format('d/m/Y g:i a') }}</td>
                                                                                    <td>{{ cpdate($airport->package->departure_from_date)->diffInHours(cpdate($airport->package->departure_till_date)) }} uur</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>{{ $airport->package->homecoming_flight_number ?? "NO FLIGHTNUMBER GIVEN" }}</td>
                                                                                    <td>{{ $airport->package->foreign_haven }}: {{ cpdate($airport->package->homecoming_from_date)->format('d/m/Y g:i a') }}</td>
                                                                                    <td>{{ $airport->package->base_haven }}: {{ cpdate($airport->package->homecoming_till_date)->format('d/m/Y g:i a') }}</td>
                                                                                    <td>{{ cpdate($airport->package->homecoming_from_date)->diffInHours(cpdate($airport->package->homecoming_till_date)) }} uur</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td colspan="4">{!! $airport->package->description ?? "NO DESCRIPTION GIVEN" !!}
                                                                                </tr> --}}
                                                                                
                                                                            </tbody>
                                                                        </table>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                        @endforeach
                                                        @endif
                                                    </div>
                                                    @if (!$arrangement->airports->isEmpty())
                                                    <div style="margin: 20px 0px 0px 0px;">
                                                        <h4 class="h4 text-primary">Vlucht plan</h4>
                                                        @foreach ($arrangement->airports as $airport)
                                                        <table>
                                                            <thead>
                                                                <tr>
                                                                    <th>Veld naam</th>
                                                                    <th>Inhoud</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>Vlucht retour</td>
                                                                    <td>
                                                                        <table>
                                                                            <thead>
                                                                                <tr>
                                                                                    <th class="text-primary">{{ $airport->package->base_haven }} - {{ $airport->package->foreign_haven }}</th>
                                                                                    <th>Inhoud</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                
                                                                                <tr>
                                                                                    <td>Plan name</td>
                                                                                    <td>{{ $airport->package->base_haven }} - {{ $airport->package->foreign_haven }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>Carrier</td>
                                                                                    <td>{{ $airport->package->organizer }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>Prijs</td>
                                                                                    <td>&euro; {{ $airport->package->price }} p.p.</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>Transfer</td>
                                                                                    <td>{{ $airport->package->transfer_included ? "Inclusief" : "Optional" }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>Transfer prijs</td>
                                                                                    <td>&euro; {{ $airport->package->transfer_price }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>Vluchten</td>
                                                                                    <td><em>De net aangemaakte vluchten selecteren</em></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>Bagage</td>
                                                                                    <td><em>Nieuw onderdeel, over het algemeen handbagage 7kg en extra is per reis afhankelijk</em></td>
                                                                                </tr>
                                                                                
                                                                            </tbody>
                                                                        </table>    
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                        @endforeach
                                                    </div>
                                                    @endif
                                                </div>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <div class="cell small-2">
            <div data-sticky-container>
                <div class="sticky" data-sticky data-margin-top="0" id="navigation-menu">
                    <h4 class="h4">Navigatie</h4>
                    <ul class="menu vertical expanded" data-magellan style="border-left: 1px solid gray; height: 95vh; overflow-y: scroll; overflow-x:hidden">
                        @foreach ($destinations as $des)
                        <li>
                            <a href="#{{ $des->cleanname }}">{{ $des->name }}</a>
                            <ul class="menu vertical nested" data-magellan>
                                @foreach ($events[$des->name] as $event_date => $arr_collection)
                                <li><a href="#{{ $des->cleanname.$event_date }}">{!! "$des->name event <br /> $event_date" !!}</a></li>
                                @endforeach
                            </ul>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

    </main>

    <script src="{{ asset("js/app.js") }}"></script>
</body>
</html>