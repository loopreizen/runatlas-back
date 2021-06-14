@extends('bhr.layouts.tableview')

@section('title')
	Flight Plans
@endsection

@section('table')
	@bhrtable

		@slot('thead')
		<th>Hash</th>
		<th>Airport</th>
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
			@foreach ($flight_plan as $fp)
				<tr>
					<td>HASH</td>
					<td>HASH</td>
					<td>HASH</td>
					<td>HASH</td>
					<td>HASH</td>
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