@extends('bhr.layouts.formview')

@section('breadcrumbs')
@isset ($airport)
{{-- {{ Breadcrumbs::render('bhr-airports-edit', $airport) }} --}}
@else
{{-- {{ Breadcrumbs::render('bhr-airports-create', $wp) }} --}}
@endif
@endsection

@section('title')
{{ ucfirst(__('Day by day description')) }}
@endsection

@section('form')
	<div class="grid-x grid-padding-x">
		<div class="auto cell">
			{!! Form::open(['route' => ['bhr-arrangements-save-daybyday', $wp->uuid, $arrangement->uuid], 'method' => 'put']) !!}
			<fieldset class="fieldset">
				<div class="grid-x grid-padding-x large-up-3 medium-up-2">
					@foreach ($date_range as $date)
					<div class="cell">
						Day {{ $loop->iteration }} - {{ $date->formatLocalized('%A, %d %B %Y') }}
						{!! Form::hidden('day_by_day[d'.$date->format('Ymd').'][date]', $date) !!}
						{!! Form::textarea('day_by_day[d'.$date->format('Ymd').'][description]', $arrangement->day_by_day->{'d'.$date->format('Ymd')}->description ?? null) !!}
					</div>
					@endforeach
				</div>
				<button type="submit" class="button">@icon('b-save') {{ __('save') }}</button>
			</fieldset>
			{!! Form::close() !!}

		</div>
	</div>
@endsection
