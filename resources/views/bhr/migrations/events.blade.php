<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Events</title>
</head>
<body>
    <main>
        @php
        $ei = 1;
        $ri = 1;    
        @endphp
        @foreach ($events as $event => $arrangements)
            <section>
                @if ($event === 'event_count')
                {{ $event }}: {{ $arrangements }} <br />    
                @else
                {{ $event }} <br/>
                @foreach ($arrangements as $event_date => $arrangement_collection)
                    &emsp; - event {{ $ei }}: {{ cpdate($event_date)->formatLocalized('%A, %d %B %Y') }}<br/>
                    <table style="width: 1000px; margin: 0 auto;">
                        <thead>
                            <tr>
                                <th align="right">#</th>
                                <th align="left">Name</th>
                                <th align="right">Event date</th>
                                <th align="right">Departure date</th>
                                <th align="right">Homecoming date</th>
                                <th align="right">Duration</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($arrangement_collection as $arrangement)
                            <tr>
                                <td align="right">{{ $ri }}</td>
                                <td align="left" style="width: 300px;">{{ $arrangement->name }}</td>
                                <td align="right">{{ $arrangement->event_date }}</td>
                                <td align="right">{{ $arrangement->departure_date }}</td>
                                <td align="right">{{ $arrangement->homecoming_date }}</td>
                                <td align="right">{{ $arrangement->duration }} nachten</td>
                            </tr>
                            @php
                                $ri++;
                            @endphp
                            @endforeach
                        </tbody>
                    </table>
                    @php
                        $ei++;
                    @endphp
                @endforeach
                @endif
                
            </section>
        @endforeach
    </main>
</body>
</html>