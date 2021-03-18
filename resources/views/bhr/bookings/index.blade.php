@extends('bhr.layouts.tableview')

@section('title')
	{{ ucfirst(__('Bookings')) }}
@endsection

@section('breadcrumbs')
{{ Breadcrumbs::render('bhr-booking-home') }}
@endsection

@section('table')
{!! Form::open(['route' => ['bhr-booking-home'], 'method' => 'GET']) !!}	
	<input type="text" name="q" value="{{ request()->get('q') }}">
{!! Form::close() !!}

	@bhrtable
		@slot('thead')
            <th>Full Name</th>
			<th>Code</th>
            <th>Departure Date</th>
			<th>Mail</th>
            <th>Booking Status</th>
            <th>Total Price</th>
			{{-- @if (!is_null($d))
			<th><a href="{{ route('bhr-arrangements-create', [$wp->uuid, 'd' => $d->uuid ]) }}" class="text success">@icon('b-plus') {{ strtoupper(__('new')) }}</a></th>
			@else
			<th><a href="{{ route('bhr-arrangements-create', [$wp->uuid]) }}" class="text success">@icon('b-plus') {{ strtoupper(__('new')) }}</a></th>
			@endif --}}
		@endslot

		@if ($bookings->count() > 0)
			@foreach ($bookings as $a)
			<tr onclick="window.location.href='{{ route('bhr-booking-show', [$a->uuid]) }}'">
				<td style="cursor: pointer;">
					<h6 class="dashboard-table-text">{{ $a->first_name }} {{ $a->last_name }}</h6>
					<span class="dashboard-table-timestamp">{{ __('booked on') }}: {{ $a->created_at->format('d-m-Y') }}</span>
				</td>
				<td style="cursor: pointer;">
					<h6 class="dashboard-table-text">{{ $a->code }}</h6>
				</td>
                <td style="cursor: pointer;">
                    <h6 class="dashboard-table-next">{{ \Carbon\Carbon::parse($a->departure_date)->formatLocalized('%A, %d %B %Y') }}</h6>
                    <span class="dashboard-table-timestamp">{{ ucfirst(__('homecoming date')) }}: {{ $a->homecoming_date }}, {{ __("$a->duration nights") }}</span>
                </td>			
                <td style="cursor: pointer;">
                    @if ($a->mail_send == 1)
                        <h6 class="dashboard-table-text" style="color: #279e92; font-weight: bold">{{ ucfirst(__('mail sent')) }}</h6>
                    @else
                        <h6 class="dashboard-table-text" style="color: #cc4b37; font-weight: bold">{{ ucfirst(__('mail not sent')) }}</h6>
                    @endif
                </td>
                <td style="cursor: pointer;">
                    @if ($a->completed == 1)
                        <h6 class="dashboard-table-text" style="color: #279e92; font-weight: bold">{{ ucfirst(__('is completed')) }}</h6>
                    @else
                        <h6 class="dashboard-table-text" style="color: #cc4b37; font-weight: bold">{{ ucfirst(__('is not completed')) }}</h6>
                    @endif
                </td>
                <td style="cursor: pointer;">
                    <h6 class="dashboard-table-text" style="font-weight: bold">€ {{ price($a->price_total, true) }}</h6>
                </td>
				{{-- <td style="width: 200px;">
					<div class="button-group no-gap small">
						@if ($a->creation_method === 'automatic')
							<a class="button clear" href="{{ route('bhr-arrangements-show', [$wp->uuid, $a->uuid]) }}">{{ __('view') }}</a>
						@else
							<a class="button clear" href="{{ route('bhr-arrangements-show', [$wp->uuid, $a->uuid]) }}">{{ __('view') }}</a>
						@endif
						
						<a class="button clear alert" onclick="deleteArrangement('{{ $a->uuid }}');">{{ __('delete') }}</a>	
						<form id="delete-arrangement-{{ $a->uuid }}" method="post" action="{{ route('bhr-arrangements-destroy', [$wp->uuid, $a->uuid]) }}">
							@csrf @method('DELETE')
							<input type="hidden" name="arrangement" value="{{ $a->uuid }}">
						</form>
					</div>
				</td> --}}
			</tr>
			@endforeach
		@else
			<tr>
				<td colspan="8" class="text-center">NO ARRANGEMENTS FOUND.. </td>
			</tr>
		@endif

	@endbhrtable
@endsection
{{-- 
@push('scripts')
<script type="text/javascript">
	function deleteArrangement(uuid) {
		if(confirm('Are you sure you want to delete this arrangement?') == true){
			document.getElementById('delete-arrangement-'+uuid).submit();
		}

		return false;
	}
</script>
@endpush --}}