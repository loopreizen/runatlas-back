<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Migrate to new system</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

    <main>
        <section id="intro">
        <h1 class="h4">Migratie RunAtlas - Loopreizen.nl naar GEMS</h1>
        <p class="lead">
            Om het overzetten van de gegevens binnen RunAtlas van Loopreizen.nl naar GEMS makkelijker te maken, is hier een document voor aangemaakt met daarin alle inhoud uit de database. <br />
            Het kopieeren en plakken vanuit een word document zou in Wordpress goed moeten gaan. <br /><br />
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
                        <li></li>
                    </ul>
                </li>
            </ul>
        </p>
        </section>
        <section id="bestemmingen">
            <h2 class="h3">Bestemmingen</h2>
                @foreach ($destinations as $destination)
                <hr />
                <div class="grid-x grid-padding-x" id="destination-{{ $destination->cleanname }}">
                    <div class="cell large-3">
                        <span class="h3">{{ $destination->name }}</span><br />
                        <a href="{{ route('bhr-migrate-show-destination', ["destination" => $destination->uuid]) }}">Klik hier om te isoleren</a> <br />
                        <a href="#intro">Terug naar top</a>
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
                                    <td>Hotels</td>
                                    <td>
                                        @foreach ($destination->hotels as $hotel)
                                            <a href="#hotel-{{ $hotel->cleanname }}">{{ $hotel->name }}</a>;
                                        @endforeach
                                    </td>
                                </tr>
                                <tr>
                                    <td>Arrangements</td>
                                    <td>
                                        @foreach ($destination->arrangements as $arrangement)
                                            @if ($arrangement->name !== null)
                                            <a href="#arrangement-{{ $arrangement->cleanname }}">{{ $arrangement->name ?? "NO NAME FOUND" }}</a>;
                                            @endif
                                        @endforeach
                                    </td>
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
                                        {{ $destination->images->header ?? "NO HEADER IMAGE" }} <br />
                                        {{ $destination->images->display ?? "NO DISPLAY IMAGE" }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                @endforeach
            </section>
        </section>
        <section id="arrangementen">
            <h2 class="h3">Arrangementen</h2>
                @foreach ($arrangements as $arrangement)
                @if(is_null($arrangement))
                @dd(NULL)
                    @php
                        continue;
                    @endphp
                @endif
                <hr />
                <div class="grid-x grid-padding-x" id="arrangement-{{ $arrangement->cleanname }}">
                    <div class="cell large-3">
                        <span class="h3">{{ $arrangement->name }}</span><br />
                        <a href="#intro">Terug naar top</a>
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
                                        Evenement datum: {{ cpdate($arrangement->event_date)->format('d-m-Y') }} <br />
                                        Boekbare data: {{ $arrangement->bookable_from_date }} t/m {{ $arrangement->bookable_till_date }} <br />
                                        Reis data: {{ $arrangement->departure_date }} t/m {{ $arrangement->homecoming_date }} <br />
                                        Reis dagen: {{ $arrangement->duration }} nachten, {{ $arrangement->duration + 1 }} dagen
                                    </td>
                                </tr>
                                <tr>
                                    <td>Prijzen</td>
                                    <td>
                                        Startbewijs: &euro; {{ $arrangement->price }} <br />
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
                                    <td>beschrijving</td>
                                    <td>{!! $arrangement->description !!}</td>
                                </tr>
                                <tr>
                                    <td>including</td>
                                    <td>{!! $arrangement->including !!}</td>
                                </tr>
                                <tr>
                                    <td>excluding</td>
                                    <td>{!! $arrangement->excluding !!}</td>
                                </tr>
                                <tr>
                                    <td>pasta party</td>
                                    <td>{!! $arrangement->pasta !!}</td>
                                </tr>
                                <tr>
                                    <td>expo</td>
                                    <td>{!! $arrangement->expo !!}</td>
                                </tr>
                                <tr>
                                    <td>course</td>
                                    <td>{!! $arrangement->course !!}</td>
                                </tr>
                                <tr>
                                    <td>warming_up</td>
                                    <td>{{ $arrangement->warming_up }}</td>
                                </tr>
                                <tr>
                                    <td>weather</td>
                                    <td>{{ $arrangement->weather }}</td>
                                </tr>
                                <tr>
                                    <td>evenement herinnering</td>
                                    <td>{{ $arrangement->event_memory }}</td>
                                </tr>
                                <tr>
                                    <td>Tijdslimiet</td>
                                    <td>{{ $arrangement->time_limit }}</td>
                                </tr>
                                <tr>
                                    <td>Van dag tot dag</td>
                                    <td>
                                        <dl>
                                        @if (is_null($arrangement->day_by_day))
                                            NO DAY BY DAY FOUND
                                        @else
                                        @foreach ($arrangement->day_by_day as $dbd)
                                            <dt>{{ cpdate($dbd->date)->formatLocalized('%A, %d %B %Y') }}</dt>
                                            <dd>{{ $dbd->description }}</dd>
                                        @endforeach
                                        @endif
                                        </dl>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Geo start locatie</td>
                                    <td><strong>Start adres: {{ $arrangement->start_address }}</strong> <br />
                                        geo locatie object: {{ var_dump($arrangement->geo_start) }}</td>
                                </tr>
                                <tr>
                                    <td>Geo finish locatie</td>
                                    <td><strong>Finish adres: {{ $arrangement->finish_address }}</strong> <br />
                                        geo locatie object: {{ var_dump($arrangement->geo_finish) }}</td>
                                </tr>
                                <tr>
                                    <td>Geo expo locatie</td>
                                    <td><strong>Expo adres: {{ $arrangement->finish_address }}</strong> <br />
                                        geo locatie object: {{ var_dump($arrangement->geo_finish) }}</td>
                                </tr>
                                <tr>
                                    <td>Afbeeldingen</td>
                                    <td>
                                        @if (is_null($arrangement->images))
                                            NO IMAGES FOUND
                                        @else
                                        header: {{ $arrangement->images->header ?? "NO IMAGE FOUND"}} <br />
                                        square: {{ $arrangement->images->square ?? "NO IMAGE FOUND"}} <br />
                                        coursemap: {{ $arrangement->images->coursemap ?? "NO IMAGE FOUND"}} <br />
                                        elevationmap: {{ $arrangement->images->elevationmap ?? "NO IMAGE FOUND"}} <br />
                                        spotlight-card: {{ $arrangement->images->{'spotlight-card'} ?? "NO IMAGE FOUND"}}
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

        <section id="hotels">
            <h2 class="h3">Hotels ({{ $hotels->count() }} total)</h2>

                @foreach ($hotels as $hotel)
                <hr />
                <div class="grid-x grid-padding-x" id="hotel-{{ $hotel->cleanname }}">
                    <div class="cell large-3">
                        <span class="h3">{{ $hotel->name }}</span><br />
                        <a href="#intro">Terug naar top</a>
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
                                        {{ $hotel->images->front ?? "NO FRONT IMAGE" }} <br />
                                        {{ $hotel->images->beds ?? "NO BEDS IMAGE" }} <br />
                                        {{ $hotel->images->other ?? "NO OHTER IMAGE" }}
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


</body>
</html>