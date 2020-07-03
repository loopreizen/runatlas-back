@extends('bhr.layouts.formview')

@section('title')
	@isset ($arrangement)
		{{	ucfirst(__('edit arrangement for :profile > :name', ['profile' => $arrangement->webprofile->name ?? "Nameless", 'name' => $d->name])) }}
	@else
		@if (!is_null($d))
		{{	ucfirst(__('new arrangement for :profile > :name', ['profile' => $wp->name ?? "Nameless", 'name' => $d->name])) }}
			@else
		{{	ucfirst(__('new arrangement for :profile', ['profile' => $wp->name ?? "Nameless"])) }}
		@endif
	@endisset
@endsection

@section('breadcrumbs')
	@isset ($arrangement)
		{{ Breadcrumbs::render('bhr-arrangements-edit', $arrangement) }}
    @else
		@if (!is_null($d))
		{{ Breadcrumbs::render('bhr-arrangements-destination-create', $wp, $d) }}
		@else
		{{ Breadcrumbs::render('bhr-arrangements-create', $wp) }}
		@endif
	@endisset
@endsection

@section('form')
@isset($arrangement)
{!! Form::model($arrangement, ['route' => ['bhr-arrangements-update', $wp->uuid, $arrangement->uuid], 'method' => 'PUT']) !!}
@else
{!! Form::open(['route' => ['bhr-arrangements-store', $wp->uuid], 'method' => 'POST']) !!}
@endisset
	<div class="grid-x grid-padding-x">
		<div class="large-6 cell">
			<fieldset class="fieldset">
				<legend>Base info</legend>

				<div class="grid-x grid-padding-x">
					<div class="auto cell"></div>
				</div>

				<div class="grid-x grid-padding-x">
					<div class="auto cell">
						{!! Form::label('destination_uuid', ucfirst(__('destination'))) !!}
						{!! Form::select('destination_uuid', $des_selection, $d->uuid ?? "", ['placeholder' => ucfirst(__('select a destination'))."..."]) !!}

						{{-- {!! Form::label('type', ucfirst(__('type arrangement'))) !!}
						{!! Form::select('type', ['budget' => 'budget', 'comfort' => 'comfort', 'deluxe' => 'deluxe'], null, ['placeholder' => ucfirst(__('select a type'))."...", 'disabled' => true]) !!} --}}
					</div>
					<div class="auto cell">
						<h6>Status</h6>
						{!! Form::zfCheckbox('concept', 'concept') !!}
						{!! Form::zfCheckbox('offline', 'offline') !!}
						{!! Form::zfCheckbox('sold_out', 'sold out') !!}
					</div>
				</div>

				<h6>Arrangement range</h6>
				{{-- {!! Form::inputWithIcon('number', 'duration', ucfirst(__('duration in nights')), true, 'b-bed') !!} --}}
				<div class="grid-x grid-padding-x">
					<div class="auto cell">
						{!! Form::inputWithIcon('date', 'departure_date', ucfirst(__('date of departure')), true, 'b-luggage') !!}
					</div>
					<div class="auto cell">
						{!! Form::inputWithIcon('date', 'homecoming_date', ucfirst(__('date of homecoming')), true, 'b-home') !!}
					</div>
				</div>

				<h6>Bookable range</h6>
				<div class="grid-x grid-padding-x">
					<div class="auto cell">
						{!! Form::inputWithIcon('date', 'bookable_from_date', ucfirst(__('from')), true, 'b-calendar') !!}
					</div>
					<div class="auto cell">
						{!! Form::inputWithIcon('date', 'bookable_till_date', ucfirst(__('till')), true, 'b-calendar') !!}
					</div>
				</div>
				
				<div class="small button-group no-gap">
					<a href="{{ url()->previous() }}" class="button clear">{{ __('back') }}</a>
					{!! Form::button(__('save'), ['type' => 'submit', 'class' => 'button']) !!}
				</div>
			</fieldset>
			
		</div>
		<div class="large-6 cell">
			@isset ($arrangement)
			<fieldset class="fieldset">
				<legend>Images</legend>

				<label>@icon('b-picture') {{ ucfirst(__('display')) }}
				{!! Form::select('images[display]', $selection, $arrangement->images->display ?? null) !!}
				</label>
			
			</fieldset>
			@endisset			
		</div>

	</div>
{!! Form::close() !!}
@endsection
