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
        $i = 1;    
        @endphp
        @foreach ($events as $event => $arrangements)
            <section>
                @if ($event === 'event_count')
                {{ $event }}: {{ $arrangements }} <br />    
                @else
                {{ $event }} <br/>
                @foreach ($arrangements as $event_date => $arrangement_collection)
                    &emsp; - event {{ $i }}: {{ cpdate($event_date)->formatLocalized('%A, %d %B %Y') }}<br/>
                    @foreach ($arrangement_collection as $arrangement)
                    &emsp; &emsp; - {{ $arrangement->name }} ({{ $arrangement->duration }} nachten) : {{ $arrangement->departure_date }} - {{ $arrangement->homecoming_date }}<br/>
                    @endforeach
                    @php
                        $i++;
                    @endphp
                @endforeach
                @endif
                
            </section>
        @endforeach
    </main>
</body>
</html>