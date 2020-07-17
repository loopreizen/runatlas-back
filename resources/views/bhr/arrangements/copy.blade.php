@extends('bhr.layouts.showview')

@section('title')
    {{ ucfirst(__('copy')) }} {{ $wp->name }} > {{ $arrangement->destination->name }} {{ $arrangement->distance->name ?? "not set yet"}} {{ \Carbon\Carbon::parse($arrangement->event_date)->format('Y') }}
@endsection

@section('breadcrumbs')
{{ Breadcrumbs::render('bhr-arrangements-copy', $arrangement) }}	
@endsection

@section('content')
    {{ Form::model($arrangement, ['route' => ['bhr-arrangements-storeCopy', $wp->uuid, $arrangement->uuid], 'method' => 'POST']) }}
	<div class="grid-x grid-padding-x">
		<div class="large-6 cell">
			<fieldset class="fieldset">
				<legend>Base info</legend>

				<div class="grid-x grid-padding-x">
					<div class="auto cell"></div>
				</div>

				<div class="grid-x grid-padding-x">
					<div class="small-6 cell">
                        
                        {!! Form::zfInput('text', 'name', 'Name of the event', true) !!}

                        <div class="grid-x grid-padding-x">
                            <div class="cell auto">
                                {!! Form::label('distance_uuid', ucfirst(__('distance'))) !!}
                                {!! Form::select('distance_uuid', $dis_selection, $l->uuid ?? "", ['placeholder' => ucfirst(__('select a distance'))."..."]) !!}
                            </div>
                        </div>

					</div>
					<div class="small-6 cell">
                        <div class="grid-x grid-padding-x">
                            <div class="cell auto">
                                {!! Form::inputWithIcon('number', 'price', 'Price for bib', true, 'b-euro', null, ['step' => '0.01', 'min' => '0']) !!}
                            </div>
                        </div>
					</div>
				</div>

                <h5 class="type-sidelines soft" style="padding: 1.25rem 0 0 0;"><span>@icon('b-calendar') Date &amp; Time</span></h5>
                
                <h6 class="subheader">Arrangement range</h6>
				
				<div class="grid-x grid-padding-x">
					<div class="auto cell">
						{!! Form::inputWithIcon('date', 'departure_date', ucfirst(__('date of departure')), true, 'b-luggage') !!}
					</div>
					<div class="auto cell">
						{!! Form::inputWithIcon('date', 'homecoming_date', ucfirst(__('date of homecoming')), true, 'b-home') !!}
					</div>
				</div>

				<h6 class="subheader">Bookable range</h6>
				<div class="grid-x grid-padding-x">
					<div class="auto cell">
						{!! Form::inputWithIcon('date', 'bookable_from_date', ucfirst(__('from')), true, 'b-calendar') !!}
					</div>
					<div class="auto cell">
						{!! Form::inputWithIcon('date', 'bookable_till_date', ucfirst(__('till')), true, 'b-calendar') !!}
					</div>
                </div>
                
				<div class="grid-x grid-padding-x">
					<div class="auto cell callout">
                        <h6 class="subheader">Event dates</h6>
                        <div class="grid-x grid-padding-x">
                            <div class="cell auto">{!! Form::inputWithIcon('date', 'event_date', 'Date of the event', true, 'b-calendar') !!}</div>
                        	<div class="cell auto">{!! Form::inputWithIcon('time', 'event_time', 'Start time', true, 'b-clock') !!}</div>
                        	<div class="cell auto">{!! Form::inputWithIcon('time', 'time_limit', 'Time limit', true, 'b-clock') !!}</div>
                        </div>
					</div>
				</div>

				<div class="small button-group no-gap" style="margin-top: 35px;">
					<a href="{{ url()->previous() }}" class="button clear">{{ __('back') }}</a>
					{!! Form::button(icon('b-save')." ".__('save'), ['type' => 'submit', 'class' => 'button']) !!}
				</div>
			</fieldset>
		</div>
    {{ Form::close() }}
@endsection