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
@foreach ($arrangements as $arrangement)
        <div class="grid-x grid-padding-x">
            <div class="cell large-3">
                <h4 class="h4">{{ $arrangement->name }}</h4>
            </div>
            <div class="cell large-9">
                <div>
                    <h4 class="h4">Evenement details</h4>
                    <p>Hoofd informatie waar ook de koppeling met de backend plaats vindt.</p>
                    <table>
                        <thead>
                            <tr>
                                <th>Veld naam</th>
                                <th>Inhoud</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- <tr>
                                <td>Boeking slug</td>
                                <td>{{ $arrangement->cleanname ?? \Str::kebab($arrangement->destination->name." 
                                ".$arrangement->distance->name) }}</td>
                            </tr> --}}
                            <tr>
                                <td>Start datum</td>
                                <td>{{ cpdate($arrangement->departure_date)->format('d/m/Y') }}</td>
                            </tr>
                            <tr>
                                <td>Eind datum</td>
                                <td>{{ cpdate($arrangement->homecoming_date)->format('d/m/Y') }}</td>
                            </tr>
                            <tr>
                                <td>Evenement datum</td>
                                <td>{{ cpdate($arrangement->event_date)->format('d/m/Y') }}</td>
                            </tr>
                            <tr>
                                <td>Boekbaar tot</td>
                                <td>{{ cpdate($arrangement->deadline)->format('d/m/Y') }}</td>
                            </tr>
                            <tr>
                                <td>Vanaf prijs</td>
                                <td>&euro; {{ $arrangement->cheapest() ?? "???" }}</td>
                            </tr>
                            <tr>
                                <td>Start locatie</td>
                                <td>{{ $arrangement->start_address }}</td>
                            </tr>
                            <tr>
                                <td>Finish locatie</td>
                                <td>{{ $arrangement->finish_address }}</td>
                            </tr>
                            <tr>
                                <td>Expo locatie</td>
                                <td>{{ $arrangement->expo_address }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div>
                <h4 class="h4">1. Header with image</h4>
                <p>Hier komt een header image, titel van het evenement en subtitel. (Book now button aan)</p>
                <table>
                    <thead>
                        <tr>
                            <th>Veld naam</th>
                            <th>Inhoud</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>header</td>
                            <td>
                            @if (!is_null($arrangement->images))
                                @if (object_image_exists($arrangement->images,'header'))
                                <figure>
                                    <img loading="lazy" src="{{ asset('media'.$arrangement->images->header) }}" alt="">
                                    <figcaption></figcaption>
                                </figure>
                                @endif
                            @endif
                            </td>
                        </tr>
                        <tr>
                            <td>naam</td>
                            <td>{{ $arrangement->name }}</td>
                        </tr>
                        <tr>
                            <td>sub titel</td>
                            <td>Geen gevonden.. Geef hier je eigen invulling aan</td>
                        </tr>
                        @if (!is_null($arrangement->slides))
                        <tr>
                            <td>slides</td>
                            <td>
                                @foreach ($arrangement->slides as $slide)
                                <figure>
                                    <img loading="lazy" src="{{ asset("media/$slide") }}" alt="">
                                    <figcaption></figcaption>
                                </figure>
                                @endforeach
                            </td>
                        </tr>                                                                    
                        @endif
                    </tbody>
                </table>
            </div>
            <div>
                <h4 class="h4">2. Includes</h4>
                <p>Hier komt alles wat inclusief in het pakket is (Vlucht, hotel, ontbijt, sbw, etc.) - image is een "icon" die daarbij past.</p>
                <table>
                    <thead>
                        <tr>
                            <th>Veld naam</th>
                            <th>Inhoud</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Inclusief</td>
                            <td>{!! $arrangement->including !!}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div>
                <h4 class="h4">3. Event details</h4>
                <p>Onder event details vallen meerdere "subelementen"</p>
                <h6 class="h6">3.1 Event details</h6>
                <table>
                    <thead>
                        <tr>
                            <th>Veld naam</th>
                            <th>Inhoud</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Evenement datum</td>
                            <td>{{ cpdate($arrangement->event_date)->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <td>Starttijd</td>
                            <td>{{ $arrangement->event_time }}</td>
                        </tr>
                        <tr>
                            <td>Tijdslimiet</td>
                            <td>{{ $arrangement->time_limit }}</td>
                        </tr>
                        <tr>
                            <td>Tijdsregistratie</td>
                            <td>Chip</td>
                        </tr>
                        <tr>
                            <td>Start locatie</td>
                            <td>{{ $arrangement->start_address }}</td>
                        </tr>
                        <tr>
                            <td>Finish locatie</td>
                            <td>{{ $arrangement->finish_address }}</td>
                        </tr>
                        <tr>
                            <td>Van dag tot dag</td>
                            <td>
                                <code>
                                @if (is_null($arrangement->day_by_day))
                                    NO DAY BY DAY FOUND
                                @else
                                @foreach ($arrangement->day_by_day as $dbd)
                                    &lt;strong&gt;{{ ucfirst(cpdate($dbd->date)->formatLocalized('%A %d %B %Y')) }}&lt;/strong&gt;<br />
                                    &lt;br /&gt;<br />
                                    &lt;p&gt;{{ $dbd->description }}&lt;/p&gt;<br />
                                    &lt;br /&gt;
                                @endforeach
                                @endif
                                </code>
                            </td>
                        </tr>
                        <tr>
                            <td>Evenement herinnering</td>
                            <td>{{ $arrangement->event_memory }}</td>
                        </tr>
                        <tr>
                            <td>Weersomschrijving</td>
                            <td>{{ $arrangement->weather }}</td>
                        </tr>
                        <tr>
                            <td>Expo tekst</td>
                            <td>{!! $arrangement->expo !!}</td>
                        </tr>
                    </tbody>
                </table>
                <h6 class="h6">3.2 Price & Package</h6>
                <table>
                    <thead>
                        <tr>
                            <th>Veld naam</th>
                            <th>Inhoud</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Startbewijs prijs</td>
                            <td>&euro; {{ price($arrangement->price, true) }}</td>
                        </tr>
                        <tr>
                            <td>Type transport</td>
                            <td>
                                @if ($arrangement->airports->isEmpty())
                                    Eigen vervoer
                                @else
                                    Vluchten
                                @endif    
                            </td>
                        </tr>
                    </tbody>
                </table>
                <h6 class="h6">3.3 Lodging</h6>
                <table>
                    <thead>
                        <tr>
                            <th>Veld naam</th>
                            <th>Inhoud</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Hotels</td>
                            <td>
                                @foreach ($arrangement->hotels as $hotel)
                                <a href="#hotel-{{ $hotel->cleanname }}">{{ $hotel->name }}</a>;
                                @endforeach
                            </td>
                        </tr>
                    </tbody>
                </table>
                @if (!$arrangement->airports->isEmpty())
                <h6 class="h6">3.4 Transport</h6>
                <table>
                    <thead>
                        <tr>
                            <th>Veld naam</th>
                            <th>Inhoud</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td></td>
                            <td>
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
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>    
                            </td>
                        </tr>
                    </tbody>
                </table>
                @endif
            </div>
            <div>
                <h4 class="h4">4. Slider with text</h4>
                <p>Hier voeg je foto's toe van het evenement, subtitel en tekst over het evenement</p>
                <table>
                    <thead>
                        <tr>
                            <th>Veld naam</th>
                            <th>Inhoud</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Titel</td>
                            <td>Geen gevonden.. eigen invulling aan geven</td>
                        </tr>
                        <tr>
                            <td>Tekst</td>
                            <td>{!! $arrangement->intro !!}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div>
                <h4 class="h4">5. Slider with text</h4>
                <p>Naam van de stad/plaats en tekst over deze stad/plaats</p>
                <table>
                    <thead>
                        <tr>
                            <th>Veld naam</th>
                            <th>Inhoud</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Titel</td>
                            <td>{{ $arrangement->destination->name }}</td>
                        </tr>
                        <tr>
                            <td>Tekst</td>
                            <td>{!! $arrangement->destination->description !!}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div>
                <h4 class="h4">6. Google maps</h4>
                <p>Adressen selecteren (functie wordt later in gebruik genomen)</p>
                <table>
                    <thead>
                        <tr>
                            <th>Veld naam</th>
                            <th>Inhoud</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Start locatie</td>
                            <td>{{ $arrangement->start_address }}</td>
                        </tr>
                        <tr>
                            <td>Finish locatie</td>
                            <td>{{ $arrangement->finish_address }}</td>
                        </tr>
                        <tr>
                            <td>Expo locatie</td>
                            <td>{{ $arrangement->expo_address }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div>
                <h4 class="h4">7. Slider with text</h4>
                <p>Titel is altijd: Parcoursbeschrijving - Foto's zijn parcourskaarten en tekst is omschrijving</p>
                <table>
                    <thead>
                        <tr>
                            <th>Veld naam</th>
                            <th>Inhoud</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Kaart</td>
                            <td>
                            @if (!is_null($arrangement->images))
                                @if (object_image_exists($arrangement->images,'coursemap'))
                                <figure>
                                    <img loading="lazy" src="{{ asset('media'.$arrangement->images->coursemap) }}" alt="">
                                    <figcaption></figcaption>
                                </figure>
                                @endif
                            @endif
                            </td>
                        </tr>
                        <tr>
                            <td>Titel</td>
                            <td>Parcoursbeschrijving</td>
                        </tr>
                        <tr>
                            <td>Tekst</td>
                            <td>{!! $arrangement->course !!}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div>
                <h4 class="h4">8. Video block</h4>
                <p>Titel is altijd: Warming up - textveld blijft leeg. Video voeg je toe door de URL te plakken</p>
                <table>
                    <thead>
                        <tr>
                            <th>Veld naam</th>
                            <th>Inhoud</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Warming up</td>
                            <td>{{ $arrangement->warming_up }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div>
                <h4 class="h4">9. Contact block</h4>
                <p>Contact formulier met standaardteksten en gegevens van ons invullen. Zie template</p>
                <table>
                    <thead>
                        <tr>
                            <th>Veld naam</th>
                            <th>Inhoud</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Contact formulier email</td>
                            <td>info@loopreizen.nl</td>
                        </tr>
                        <tr>
                            <td>Contact formulier titel</td>
                            <td>Informatie ontvangen over dit evenement?</td>
                        </tr>
                        <tr>
                            <td>Contact formulier subtitel</td>
                            <td>Vul het formulier in en wij reageren zo spoedig mogelijk</td>
                        </tr>
                        <tr>
                            <td>Titel</td>
                            <td>Contactgegevens</td>
                        </tr>
                        <tr>
                            <td>Subtitel</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>Telefoon nummer</td>
                            <td>+31104971180</td>
                        </tr>
                        <tr>
                            <td>Email adres</td>
                            <td>info@loopreizen.nl</td>
                        </tr>
                        <tr>
                            <td>Straat 1</td>
                            <td>Escudostraat 2</td>
                        </tr>
                        <tr>
                            <td>Straat 2</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>Straat 3</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>Stad</td>
                            <td>Barendrecht</td>
                        </tr>
                        <tr>
                            <td>Provincie</td>
                            <td>Zuid-Holland</td>
                        </tr>
                        <tr>
                            <td>Postcode</td>
                            <td>2991 XV</td>
                        </tr>
                        <tr>
                            <td>Land</td>
                            <td>Nederland</td>
                        </tr>                                                                
                    </tbody>
                </table>
            </div>
        </div>
@endforeach
    </main>
</body>
</html>