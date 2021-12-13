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
        <section id="destinations">
            <h2 class="h3">{{ $destination->name }}</h2>
            <hr />
            <div class="grid-x grid-padding-x" id="destination-{{ $destination->cleanname }}">
                <div class="cell large-3">
                    <span class="h3">{{ $destination->name }}</span><br />
                    <a href="{{ route('bhr-migrate-index') }}">Klik hier om te isoleren</a>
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
                                    {{ $destination->images->header ?? "NO HEADER IMAGE" }} <br />
                                    {{ $destination->images->display ?? "NO DISPLAY IMAGE" }}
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
                                <td>Arrangements</td>
                                <td>
                                    @foreach ($destination->arrangements as $arrangement)
                                        <a href="#arrangement-{{ $arrangement->cleanname }}">{{ $arrangement->name }}</a>;
                                    @endforeach
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </section>
    <section id="arrangements">
        <h2 class="h3">Arrangementen</h2>
            @foreach ($destination->arrangements as $arrangement)
            <hr />
            <div class="grid-x grid-padding-x" id="arrangement-{{ $arrangement->cleanname }}">
                <div class="cell large-3">
                    <span class="h3">{{ $arrangement->name }}</span>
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
                                <td>concept</td>
                                <td>{{ $arrangement->concept ? "JA" : "NEE" }}</td>
                            </tr>
                            <tr>
                                <td>offline</td>
                                <td>{{ $arrangement->offline ? "JA" : "NEE" }}</td>
                            </tr>
                            <tr>
                                <td>beschrijving</td>
                                <td>{!! $arrangement->description !!}</td>
                            </tr>
                            <tr>
                                <td>Afbeeldingen</td>
                                <td>
                                    {{ $arrangement->images->header ?? "NO HEADER IMAGE" }} <br />
                                    {{ $arrangement->images->square ?? "NO SQUARE IMAGE" }} <br />
                                    {{ $arrangement->images->card ?? "NO CARD IMAGE" }}
                                </td>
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
                        </tbody>
                    </table>
                </div>
            </div>
            @endforeach
        </section>
    </section>

    <section id="hotels">
        <h2 class="h3">Hotels</h2>
            @foreach ($destination->hotels as $hotel)
            <hr />
            <div class="grid-x grid-padding-x" id="hotel-{{ $hotel->cleanname }}">
                <div class="cell large-3">
                    <span class="h3">{{ $hotel->name }}</span>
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
    </main>


</body>
</html>