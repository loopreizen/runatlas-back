destination,event_dates,settings,merchants,bibs,hotels,extras,insurances,flights,flight_plans<br/>
@foreach ($destinations as $des)
@foreach ($events[$des->name] as $event_date => $arrangement_collection)
@php
    $arrangement = $arrangement_collection->first();
@endphp
@if(is_null($arrangement))
    @php
        continue;
    @endphp
@endif
{{ $des->name }},{{ $event_date }},,,,,,,@if ($arrangement->airports->isEmpty())N.V.T @endif,@if ($arrangement->airports->isEmpty())N.V.T @endif<br />
@endforeach
@endforeach