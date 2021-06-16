@extends('bhr.layouts.tableview')

@section('title')
	Flight Plans
@endsection

@section('table')
	@bhrtable

		@slot('thead')
		<th>Plan Code</th>
		<th>Departure</th>
		<th>Flights</th>
		<th>Flight Type</th>
		<th><a href="{{ route('bhr-flight_plans-create') }}" class="text success">@icon('b-plus') NEW</a></th>
		@endslot

		@if(count($flight_plans) <= 0)
			<tr>
				<td colspan="5" class="text-center">
					<a href="{{ route('bhr-flight_plans-create') }}" class="text primary">NO FLIGHT PLAN FOUND.. CLICK HERE TO CREATE</a>
				</td>
			</tr>
		@else
			@foreach ($flight_plans as $fp)
				<tr>
					<td onclick="window.location.href='{{ route('bhr-flight_plans-show', [$fp->id]) }}'" style="cursor: pointer;">
						<h6 class="dashboard-table-text">{{ $fp->plan_code }}</h6>
						<span class="dashboard-table-timestamp">Created at: {{ $fp->created_at->format('d-m-Y') }}</span>
					</td>
					<td onclick="window.location.href='{{ route('bhr-flight_plans-show', [$fp->id]) }}'" style="cursor: pointer;">
						<h6 class="dashboard-table-text">{{ $fp->departure }}</h6>
						<span class="dashboard-table-timestamp">{{ $fp->start_port }} </span>
					</td>
					<td onclick="window.location.href='{{ route('bhr-flight_plans-show', [$fp->id]) }}'" style="cursor: pointer;">{{ count($fp->flights) }}</td>
					<td onclick="window.location.href='{{ route('bhr-flight_plans-show', [$fp->id]) }}'" style="cursor: pointer;">{{ strtoupper($fp->flight_type) }}</td>
					<td style="width: 250px;">
						<form action="{{ route('bhr-flight_plans-remove') }}" method="POST">
							@csrf
							@method('DELETE')

							<a href="{{ route('bhr-flight_plans-show', [$fp->id]) }}" class="button clear small">view</a>
							<a href="{{ route('bhr-flight_plans-edit', [$fp->id]) }}" class="button clear small warning">edit</a>

							<input type="hidden" value="{{ $fp->id }}" name="flight_plan_id">
							<button type="submit" class="button clear small alert">remove</button>
						</form>
					</td>
				</tr>
			@endforeach
		@endif

	@endbhrtable
@endsection