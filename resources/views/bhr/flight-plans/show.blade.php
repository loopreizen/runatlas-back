@extends('bhr.layouts.showview')

@section('title')
    <a href="{{ route('bhr-flight_plans-home') }}" class="text primary">
        @icon('b-chevron-left') {{ ucfirst(__('flight plan :code', ['code' => $flight_plan->plan_code])) }}
    </a>
@endsection

@section('title-navigation')
<div class="button-group small">
	<a href="{{ route('bhr-flight_plans-home') }}" class="button clear">@icon('b-arrow-left') {{ __('flight plan') }}</a>
	<a href="{{ route('bhr-flight_plans-edit', [$flight_plan->id]) }}" class="button warning">@icon('b-pencil') {{ __('edit') }}</a>
</div>
@endsection

@section('content')

<div class="container">
    @bhrtable
        @slot('thead')
            <th>Flight Number</th>
            <th>Carrier</th>
            <th>Start port (/w time)</th>
            <th>End Port (/w time)</th>
            <th>Class</th>
            <th><a href="{{ route('bhr-flight_plans-flights-create', [$flight_plan->id]) }}" class="text success">@icon('b-plus') ADD</a></th>
        @endslot

        @if (count($flight_plan->flights) <= 0)
            <tr>
                <td colspan="6" class="text-center">
                    <a href="{{ route('bhr-flight_plans-flights-create', [$flight_plan->id]) }}" class="text primary">NO FLIGHTS FOUND.. CREATE THE FIRST FLIGHT</a>
                </td>
            </tr>
        @else
            @foreach ($flight_plan->flights as $flight)
            <tr>
                <td onclick="window.location.href='{{ route('bhr-flight_plans-flights-edit', [$flight_plan->id, $flight->id]) }}'" style="cursor: pointer;">{{ $flight->number }}</td>
                <td onclick="window.location.href='{{ route('bhr-flight_plans-flights-edit', [$flight_plan->id, $flight->id]) }}'" style="cursor: pointer;">{{ $flight->carrier }}</td>
                <td onclick="window.location.href='{{ route('bhr-flight_plans-flights-edit', [$flight_plan->id, $flight->id]) }}'" style="cursor: pointer;">
                    <h6>{{ $flight->base_port }}</h6>
                    <span>{{ $flight->departure->format('d-m-Y H:i') }}</span>
                </td>
                <td onclick="window.location.href={{ route('bhr-flight_plans-flights-edit', [$flight_plan->id, $flight->id]) }}" style="cursor: pointer;">
                    <h6>{{ $flight->foreign_port }}</h6>
                    <span>{{ $flight->arrival->format('d-m-Y H:i') }}</span>
                </td>
                <td onclick="window.location.href={{ route('bhr-flight_plans-flights-edit', [$flight_plan->id, $flight->id]) }}" style="cursor: pointer;">{{ $flight->class }}</td>
                <td>
                    <form action="{{ route('bhr-flight_plans-flights-remove', [$flight_plan->id]) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        
                        <input type="hidden" value="{{ $flight->id }}" name="flight_id">
                        <button type="submit" class="button clear small alert">remove</button>
                    </form>
                </td>
            </tr>
            @endforeach
        @endif
    @endbhrtable
</div>

@endsection