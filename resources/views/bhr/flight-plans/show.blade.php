@extends('bhr.layouts.showview')

@section('title')
{{ ucfirst(__('flight plan :code', ['code' => $flight_plan->plan_code])) }}
@endsection

@section('title-navigation')
<div class="button-group small">
	<a href="{{ route('bhr-flight_plans-home') }}" class="button clear">@icon('b-arrow-left') {{ __('home') }}</a>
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
            <th>@icon('b-plus') Add</th>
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
                <td>{{ $flight->number }}</td>
                <td>{{ $flight->carrier }}</td>
                <td>
                    <h6>{{ $flight->base_port }}</h6>
                    <span>{{ $flight->departure->format('d-m-Y H:i') }}</span>
                </td>
                <td>
                    <h6>{{ $flight->foreign_port }}</h6>
                    <span>{{ $flight->arrival->format('d-m-Y H:i') }}</span>
                </td>
                <td>{{ $flight->class }}</td>
            </tr>
            @endforeach
        @endif
    @endbhrtable
</div>

@endsection