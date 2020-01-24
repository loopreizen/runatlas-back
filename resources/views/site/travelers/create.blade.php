@extends('site.layouts.app')

@section('body')
<div class="grid-container">
	<div class="grid-x grid-padding-x">
		<div class="auto cell">

			@include('site.bookings.partials.progress', ['step' => 2])

			{!! Form::open(['route' => ['site-bookings-travelers-store', $booking->uuid], 'method' => 'POST']) !!}

			@for ($i = 0; $i < $booking->adults; $i++)
				@include('site.travelers.partials.form', [
					'type' => 'adult',
					'booking' => $booking,
					'bibs' => $booking->bibs,
				])
			@endfor

			@for ($i = 0; $i < $booking->children; $i++)
				@include('site.travelers.partials.form', [
					'type' => 'child',
					'booking' => $booking,
					'bibs' => $booking->bibs,
				])
			@endfor

			<button type="submit" class="button">Save the travelers</button>

			{!! Form::close() !!}
		</div>
	</div>
</div>
@endsection
