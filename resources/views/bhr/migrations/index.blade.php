<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Migrate to new system</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <style type="text/css">
        .is-active{
            background-color: #00adef;
            color: white;
        }
        .is-active:active{
            color: white;
        }
        .is-active:focus{
            color: white;
        }
    </style>
</head>
<body>

    <main>
        <nav style="position: fixed; right: 0; top: 0; background-color: white; z-index: 9;">
            <ul class="menu expanded text-center" data-magellan>
                <li><a href="#intro">Intro</a></li>
                <li><a href="#bestemmingen">Bestemmingen</a></li>
                <li><a href="#hotels">Hotels</a></li>
            </ul>
        </nav>
        <section id="intro" data-magellan-target="intro">
            <div class="grid-x">
                <div class="cell auto">
                    <h1 class="h4">Migratie RunAtlas - Loopreizen.nl naar GEMS</h1>
                    <p class="lead">
                        Om het overzetten van de gegevens binnen RunAtlas van Loopreizen.nl naar GEMS makkelijker te maken, is hier een document voor aangemaakt met daarin alle inhoud uit de database. <br />
                        Het kopieeren en plakken vanuit een word document zou in Wordpress goed moeten gaan. <br /><br />
                        <a href="{{ route('bhr-migrate-events') }}">Klik hier om de events te bekijken</a><br /><br />
                        De opstelling van dit document is alsvolgt: <br />
                        <ul>
                            <li>
                                <a href="#bestemmingen">Bestemmingen</a>
                                <ul>
                                    <li>Tekst over bestemming</li>
                                    <li>Afbeelding namen</li>
                                    <li>Hotels</li>
                                    <li>Arrangementen gekoppeld aan deze reis</li>
                                </ul>
                            </li>
                            <li>
                                <a href="#arrangementen">Arrangementen</a>
                                <ul>
                                    <li>Inhoud</li>
                                    <li>Gekoppelde hotels</li>
                                    <li>Gekoppelde luchthavens</li>
                                </ul>
                            </li>
                            <li>
                                <a href="#hotels">Hotels</a>
                                <ul>
                                    <li>Inhoud</li>
                                    <li>Gekoppelde races</li>
                                </ul>
                            </li>
                        </ul>
                    </p>
                </div>
                <div class="cell auto">
                    <ul class="menu vertical">
                        <li><a href="#">Hotels</a></li>
                        <li><a href="#">Bestemmingen</a></li>
                        <li><a href="{{  route('bhr-migrate-events') }}">Evenementen</a></li>
                    </ul>
                </div>
            </div>
        </section>
        <section id="bestemmingen" data-magellan-target="bestemmingen">
            <h2 class="h3">Bestemmingen</h2>
                @foreach ($destinations as $destination)
                <hr />
                <div class="grid-x grid-padding-x" id="destination-{{ $destination->cleanname }}">
                    <div class="cell large-3" data-sticky-container>
                        <div class="sticky" data-sticky data-margin-top="0" data-top-anchor="destination-{{ $destination->cleanname }}:top" data-btm-anchor="destination-{{ $destination->cleanname }}:bottom" >
                            <span class="h3">{{ $destination->name }}</span><br />
                            <ul class="menu" data-smooth-scroll>
                                <a href="{{ route('bhr-migrate-show-destination', ["destination" => $destination->uuid]) }}">Klik hier om te isoleren</a> <br />
                            </ul>
                        </div>
                    </div>
                    <div class="cell large-9">
                        <table>
                            <thead>
                                <tr>
                                    <th>Veld naam</th>
                                    <th>Inhoud</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>naam</td>
                                    <td>{{ $destination->name }}</td>
                                </tr>
                                <tr>
                                    <td>land</td>
                                    <td>{{ $destination->country }}</td>
                                </tr>
                                <tr>
                                    <td>land code (ISO 3166-1 alpha-3)</td>
                                    <td>{{ $destination->country_isocode }}</td>
                                </tr>
                                <tr>
                                    <td>concept</td>
                                    <td>{{ $destination->concept ? "JA" : "NEE" }}</td>
                                </tr>
                                <tr>
                                    <td>offline</td>
                                    <td>{{ $destination->offline ? "JA" : "NEE" }}</td>
                                </tr>
                                <tr>
                                    <td>beschrijving</td>
                                    <td>{!! $destination->description !!}</td>
                                </tr>
                                <tr>
                                    <td>Afbeeldingen</td>
                                    <td>
                                        @if (object_image_exists($destination->images,'header'))
                                            <figure>
                                                <img loading="lazy" src="{{ asset('media'.$destination->images->header) }}" alt="">
                                                <figcaption>header</figcaption>
                                            </figure>
                                        @endif
                                        @if (object_image_exists($destination->images,'display'))
                                            <figure>
                                                <img loading="lazy" src="{{ asset('media'.$destination->images->display) }}" alt="">
                                                <figcaption>display</figcaption>
                                            </figure>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td>Hotels</td>
                                    <td>
                                        @foreach ($destination->hotels as $hotel)
                                            <a href="#hotel-{{ $hotel->cleanname }}">{{ $hotel->name }}</a>;
                                        @endforeach
                                    </td>
                                </tr>
                                <tr>
                                    <td>Events</td>
                                    <td>
                                        <ul class="accordion" data-accordion data-allow-all-closed="true">
                                        @foreach ($events[$destination->name] as $event_date => $arrangement_collection)
                                            @foreach ($arrangement_collection as $arrangement)
                                            @if(is_null($arrangement))
                                            @dd(NULL)
                                                @php
                                                    continue;
                                                @endphp
                                            @endif
                                            <li class="accordion-item" data-accordion-item>
                                                <a href="#" class="accordion-title">{{ $arrangement->name }}</a>
                                                <div class="accordion-content" data-tab-content>
                                                    <table>
                                                        <thead>
                                                            <tr>
                                                                <th>Veld naam</th>
                                                                <th>Inhoud</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>naam</td>
                                                                <td>{{ $arrangement->name }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td>BAS leverancier</td>
                                                                <td>{{ $arrangement->bas_supplier_code ?? "NO 2BAS SUPPLIER GIVEN" }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td>bestemming</td>
                                                                <td><a href="#destination-{{ $arrangement->destination->cleanname }}">{{ $arrangement->destination->name }}</a></td>
                                                            </tr>
                                                            <tr>
                                                                <td>Hotels</td>
                                                                <td>
                                                                    @foreach ($arrangement->hotels as $hotel)
                                                                        <a href="#hotel-{{ $hotel->cleanname }}">{{ $hotel->name }}</a>;
                                                                    @endforeach
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>Flights</td>
                                                                <td>
                                                                    @foreach ($arrangement->airports as $airport)
                                                                        <a href="#{{ $airport->cleanname }}">{{ $airport->name }}</a>;
                                                                    @endforeach
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>Data</td>
                                                                <td>
                                                                    Evenement datum: {{ cpdate($arrangement->event_date)->format('d/m/Y') }} <br />
                                                                    Reis data: {{ cpdate($arrangement->departure_date)->format('d/m/Y') }} t/m {{ cpdate($arrangement->homecoming_date)->format('d/m/Y') }} <br />
                                                                    Reis dagen: {{ $arrangement->duration }} nachten, {{ $arrangement->duration + 1 }} dagen
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>Prijzen</td>
                                                                <td>
                                                                    <table>
                                                                        <thead>
                                                                            <tr>
                                                                                <th>Startbewijs</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>&euro; {{ price($arrangement->price, true) }}</td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                    <table>
                                                                        <thead>
                                                                            <tr>
                                                                                <th>Hotel</th>
                                                                                <th>Prijs per double room</th>
                                                                                <th>Prijs singleroom fee</th>
                                                                                <th>Marge</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            @foreach ($arrangement->hotels as $hotel)
                                                                            <tr>
                                                                                <td>{{ $hotel->name }}</td>
                                                                                <td>&euro; {{ $hotel->package->price }},-</td>
                                                                                <td>&euro; {{ $hotel->package->single_room_fee }},-</td>
                                                                                <td>&euro; {{ $hotel->package->profit }},-</td>    
                                                                            </tr>    
                                                                            @endforeach
                                                                            @foreach ($arrangement->airports as $airport)
                                                                            <tr>
                                                                                <td>{{ $airport->organizer }}</td>
                                                                                <td>&euro; {{ $hotel->package->price }},-</td>
                                                                                <td>&euro; {{ $hotel->package->transfer_price }},-</td>
                                                                                <td>&euro; {{ $hotel->package->profit }},-</td>    
                                                                            </tr>    
                                                                            @endforeach
                                                                        </tbody>
                                                                    </table>
                                                                    <table>
                                                                        <thead>
                                                                            <tr>
                                                                                <th>Airport</th>
                                                                                <th>Carrier</th>
                                                                                <th>Transfer</th>
                                                                                <th>Prijs p.p.</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            @foreach ($arrangement->airports as $airport)
                                                                            <tr>
                                                                                <td>{{ $airport->name }}</td>
                                                                                <td>{{ $airport->package->organizer }} ({{ $airport->package->bas_supplier }})</td>
                                                                                <td>{!! $airport->package->transfer_included ? 'INCLUSIEF' : '&euro; ' . price($hotel->package->transfer_price, true) !!}</td>
                                                                                <td>&euro; {{ $hotel->package->price }},-</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td>{{ $airport->package->departure_flight_number ?? "NO FLIGHTNUMBER GIVEN" }}</td>
                                                                                <td>{{ $airport->package->base_haven }}: {{ $airport->package->departure_from_date }}</td>
                                                                                <td>{{ $airport->package->foreign_haven }}: {{ $airport->package->departure_till_date }}</td>
                                                                                <td>{{ cpdate($airport->package->departure_from_date)->diffInHours(cpdate($airport->package->departure_till_date)) }} uur</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td>{{ $airport->package->homecoming_flight_number ?? "NO FLIGHTNUMBER GIVEN" }}</td>
                                                                                <td>{{ $airport->package->foreign_haven }}: {{ $airport->package->homecoming_from_date }}</td>
                                                                                <td>{{ $airport->package->base_haven }}: {{ $airport->package->homecoming_till_date }}</td>
                                                                                <td>{{ cpdate($airport->package->homecoming_from_date)->diffInHours(cpdate($airport->package->homecoming_till_date)) }} uur</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td colspan="4">{!! $airport->package->description ?? "NO DESCRIPTION GIVEN" !!}
                                                                            </tr>
                                                                            @endforeach
                                                                        </tbody>
                                                                    </table>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>statussen</td>
                                                                <td>
                                                                    <dl>
                                                                        Concept: {{ $arrangement->concept ? "JA" : "NEE" }} <br />
                                                                        Offline: {{ $arrangement->offline ? "JA" : "NEE" }} <br />
                                                                        Sold_out: {{ $arrangement->sold_out ? "JA" : "NEE" }} <br />
                                                                        Cancelled: {{ $arrangement->cancelled ? "JA" : "NEE" }} <br />
                                                                        On_request: {{ $arrangement->on_request ? "JA" : "NEE" }} <br />
                                                                        Pre_sign_up: {{ $arrangement->pre_sign_up ? "JA" : "NEE" }} <br />
                                                                        re_booking_active: {{ $arrangement->re_booking_active ? "JA" : "NEE" }} <br />
                                                                        Limited: {{ $arrangement->limited ? "JA" : "NEE" }} <br />
                                                                        Spotlight: {{ $arrangement->spotlight ? "JA" : "NEE" }} <br />
                                                                        allotment: {{ $arrangement->allotment ? "JA" : "NEE" }} <br />
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>Beschrijving</td>
                                                                <td>{!! $arrangement->description !!}</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Tijdslimiet</td>
                                                                <td>{{ $arrangement->time_limit }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Starttijd</td>
                                                                <td>{{ $arrangement->event_time }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Inclusief</td>
                                                                <td>{!! $arrangement->including !!}</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Exclusief</td>
                                                                <td>{!! $arrangement->excluding !!}</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Pasta party</td>
                                                                <td>{!! $arrangement->pasta !!}</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Expo tekst</td>
                                                                <td>{!! $arrangement->expo !!}</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Parcoursbeschrijving</td>
                                                                <td>{!! $arrangement->course !!}</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Warming up</td>
                                                                <td>{{ $arrangement->warming_up }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Weersomschrijving</td>
                                                                <td>{{ $arrangement->weather }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td>evenement herinnering</td>
                                                                <td>{{ $arrangement->event_memory }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Van dag tot dag</td>
                                                                <td>
                                                                    <code>
                                                                    @if (is_null($arrangement->day_by_day))
                                                                        NO DAY BY DAY FOUND
                                                                    @else
                                                                    @foreach ($arrangement->day_by_day as $dbd)
                                                                        &lt;strong&gt;{{ cpdate($dbd->date)->formatLocalized('%A %d %B %Y') }}&lt;/strong&gt;<br />
                                                                        &lt;br /&gt;<br />
                                                                        &lt;p&gt;{{ $dbd->description }}&lt;/p&gt;<br />
                                                                        &lt;br /&gt;&lt;br /&gt;
                                                                    @endforeach
                                                                    @endif
                                                                    </code>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>Geo start locatie</td>
                                                                <td>{{ $arrangement->start_address }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Geo finish locatie</td>
                                                                <td>{{ $arrangement->finish_address }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Geo expo locatie</td>
                                                                <td>{{ $arrangement->finish_address }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Afbeeldingen</td>
                                                                <td>
                                                                    @if (is_null($arrangement->images))
                                                                        NO IMAGES FOUND
                                                                    @else
                                                                        @if (object_image_exists($arrangement->images,'header'))
                                                                    <figure>
                                                                        <img loading="lazy" src="{{ asset('media'.$arrangement->images->header) }}" alt="">
                                                                        <figcaption>header</figcaption>
                                                                    </figure>
                                                                        @endif
                                                                        @if (object_image_exists($arrangement->images,'square'))
                                                                    <figure>
                                                                        <img loading="lazy" src="{{ asset('media'.$arrangement->images->square) }}" alt="">
                                                                        <figcaption>square</figcaption>
                                                                    </figure>
                                                                        @endif
                                                                        @if (object_image_exists($arrangement->images,'coursemap'))
                                                                    <figure>
                                                                        <img loading="lazy" src="{{ asset('media'.$arrangement->images->coursemap) }}" alt="">
                                                                        <figcaption>coursemap</figcaption>
                                                                    </figure>
                                                                        @endif
                                                                        @if (object_image_exists($arrangement->images,'elevationmap'))
                                                                    <figure>
                                                                        <img loading="lazy" src="{{ asset('media'.$arrangement->images->elevationmap) }}" alt="">
                                                                        <figcaption>elevationmap</figcaption>
                                                                    </figure>
                                                                        @endif
                                                                        @if (object_image_exists($arrangement->images,'spotlight-card'))
                                                                    <figure>
                                                                        <img loading="lazy" src="{{ asset('media'.$arrangement->images->{'spotlight-card'}) }}" alt="">
                                                                        <figcaption>spotlight-card</figcaption>
                                                                    </figure>
                                                                        @endif
                                                                    @endif

                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </li>
                                            @endforeach
                                        @endforeach
                                        </ul>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                @endforeach
            </section>
        </section>

        <section id="hotels" data-magellan-target="hotels">
            <h2 class="h3">Hotels ({{ $hotels->count() }} total)</h2>

                @foreach ($hotels as $hotel)
                <hr />
                <div class="grid-x grid-padding-x" id="hotel-{{ $hotel->cleanname }}">
                    <div class="cell large-3" data-sticky-container>
                        <div class="sticky" data-sticky data-top-anchor="hotel-{{ $hotel->cleanname }}:top" data-btm-anchor="hotel-{{ $hotel->cleanname }}:bottom">
                            <span class="h3">{{ $hotel->name }}</span><br />
                        </div>
                    </div>
                    <div class="cell large-9">
                        <table>
                            <thead>
                                <tr>
                                    <th>Veld naam</th>
                                    <th>Inhoud</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>naam</td>
                                    <td>{{ $hotel->name }}</td>
                                </tr>
                                <tr>
                                    <td>bestemming</td>
                                    <td><a href="#destination-{{ $hotel->destination->cleanname }}">{{ $hotel->destination->name }}</a></td>
                                </tr>
                                <tr>
                                    <td>Gekoppelde arrangementen</td>
                                    <td>
                                        @foreach ($hotel->arrangements as $arrangement)
                                        <a href="#arrangement-{{ $arrangement->cleanname }}">{{ $arrangement->name }}</a>;
                                        @endforeach
                                    </td>
                                </tr>
                                <tr>
                                    <td>Sterren</td>
                                    <td>{{ $hotel->stars }}</td>
                                </tr>
                                <tr>
                                    <td>adres</td>
                                    <td>{{ $hotel->geo->address }}</td>
                                </tr>
                                <tr>
                                    <td>concept</td>
                                    <td>{{ $hotel->concept ? "JA" : "NEE" }}</td>
                                </tr>
                                <tr>
                                    <td>offline</td>
                                    <td>{{ $hotel->offline ? "JA" : "NEE" }}</td>
                                </tr>
                                <tr>
                                    <td>allotment</td>
                                    <td>{{ $hotel->allotment ? "JA" : "NEE" }}</td>
                                </tr>
                                <tr>
                                    <td>beschrijving</td>
                                    <td>{!! $hotel->description !!}</td>
                                </tr>
                                <tr>
                                    <td>inclusief</td>
                                    <td>{!! $hotel->including ?? "NO INCLUDING" !!}</td>
                                </tr>
                                <tr>
                                    <td>exclusief</td>
                                    <td>{!! $hotel->excluding ?? "NO EXCLUDING" !!}</td>
                                </tr>
                                <tr>
                                    <td>Afbeeldingen</td>
                                    <td>
                                        @if (object_image_exists($hotel->images,'front'))
                                        <figure>
                                            <img loading="lazy" src="{{ asset('media'.$hotel->images->front) }}" alt="">
                                            <figcaption>front</figcaption>
                                        </figure>
                                        @endif
                                        @if (object_image_exists($hotel->images,'beds'))
                                        <figure>
                                            <img loading="lazy" src="{{ asset('media'.$hotel->images->beds) }}" alt="">
                                            <figcaption>beds</figcaption>
                                        </figure>
                                        @endif
                                        @if (object_image_exists($hotel->images,'other'))
                                        <figure>
                                            <img loading="lazy" src="{{ asset('media'.$hotel->images->other) }}" alt="">
                                            <figcaption>other</figcaption>
                                        </figure>
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                @endforeach
            </section>
        </section>
    </main>

    <script src="{{ asset('js/app.js') }}"></script>

</body>
</html>