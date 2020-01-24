















CLOSED!!! DO NOT USE THIS ONE ANY MORE!!
OBSOLETE!!





















@extends('bhr.layouts.formview')

@section('title')
	@if (!is_null($d))
	{{	ucfirst(__('New arrangement for :profile > :name', ['profile' => $wp->name ?? "Nameless", 'name' => $d->name])) }}
		@else
	{{	ucfirst(__('New arrangement for :profile', ['profile' => $wp->name ?? "Nameless"])) }}
	@endif
	
@endsection

@section('breadcrumbs')
	@if (!is_null($d))
	{{ Breadcrumbs::render('bhr-arrangements-destination-create', $wp, $d) }}
	@else
	{{ Breadcrumbs::render('bhr-arrangements-create', $wp) }}
	@endif
@endsection

@section('form')
	<div class="grid-x grid-padding-x">
		<div class="auto cell">
			{!! Form::open(['route' => ['bhr-arrangements-store', $wp->uuid], 'method' => 'POST']) !!}
			<fieldset class="fieldset">
				<legend>Base info</legend>

				<div class="grid-x grid-padding-x">
					<div class="auto cell">
						{!! Form::label('destination_uuid', ucfirst(__('destination'))) !!}
						{!! Form::select('destination_uuid', $des_selection, $d->uuid ?? "", ['placeholder' => ucfirst(__('select a destination'))."..."]) !!}						
					</div>
					<div class="auto cell">
						{!! Form::label('type', ucfirst(__('type arrangement'))) !!}
						{!! Form::select('type', ['budget' => 'budget', 'comfort' => 'comfort', 'deluxe' => 'deluxe'], null, ['placeholder' => ucfirst(__('select a type'))."..."]) !!}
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
			{!! Form::close() !!}
		</div>
		<div class="auto cell">
			<ul>
				<li>Select destination</li>
				<li>type selecten (budget, comfort, deluxe)</li>
				<li>departure</li>
				<li>homecoming</li>
				<li>bookable from</li>
				<li>bookable till</li>
				<li>duration</li>
				<li>(Object) day_by_day</li>
			</ul>
		</div>
	</div>

@endsection
