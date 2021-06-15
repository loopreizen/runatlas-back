@extends('bhr.layouts.tableview')

@section('title')
	Flight Plans
@endsection

@section('table')
	@bhrtable

		@slot('thead')
		<th>Plan Code</th>
		<th>Departure</th>
		<th>Step overs</th>
		<th>Departure</th>
		<th>Arrival</th>
		<th>Duration</th>
		<th><a href="{{ route('bhr-flight_plans-create') }}" class="text success">@icon('b-plus') NEW</a></th>
		@endslot

		@if(count($flight_plans) <= 0)
			<tr>
				<td colspan="7" class="text-center">
					<a href="{{ route('bhr-flight_plans-create') }}" class="text primary">NO FLIGHT PLAN FOUND.. CLICK HERE TO CREATE</a>
				</td>
			</tr>
		@else
			@foreach ($flight_plans as $fp)
				<tr>
					<td>{{ $fp->plan_code }}</td>
					<td>
						<h6 class="dashboard-table-text">{{ $fp->departure->format('d-m-Y H:i') }}</h6>
						<span class="dashboard-table-timestamp">{{ $fp->start_port }} </span>
					</td>
					<td>{{ count($fp->flights) }}</td>
					<td>{{ $fp->departure->format('d-m-Y H:i') }}</td>
					<td>fp flights last value</td>
					<td>fp flights sum count</td>
					<td>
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