@extends('bhr.layouts.formview')

@section('breadcrumbs')
@isset ($distance)
{{ Breadcrumbs::render('bhr-distances-edit', $distance) }}
@else
{{ Breadcrumbs::render('bhr-distances-create', $wp) }}
@endif
@endsection

@section('title')
@isset ($distance)
{{ ucfirst(__('editing :name', ['name' => $distance->name])) }}
@else
{{ ucfirst(__('creating an distance')) }}
@endif
@endsection

@section('form')
	<div class="grid-x grid-padding-x">
		<div class="large-9 xlarge-6 cell">
			<fieldset class="fieldset">	
				@isset ($distance)
				{!! Form::model($distance, ['route' => ['bhr-distances-update', $wp->uuid, $distance->uuid], 'method' => 'PUT']) !!}
				@else
				{!! Form::open(['route' => ['bhr-distances-store', $wp->uuid], 'method' => 'POST']) !!}
				@endisset

				<div class="grid-x grid-padding-x">
					<div class="auto cell">
						{!! Form::zfInput('text', 'name', 'Name', true) !!}
					</div>
					<div class="auto cell">
						<h5>{{ ucfirst(__('statuses')) }}</h5>
						{!! Form::zfCheckbox('offline', 'Offline') !!}
						{!! Form::zfCheckbox('concept', 'Concept') !!}
					</div>
				</div>

				{!! Form::inputWithIcon('text', 'length', 'Length', true, 'b-ruler') !!}

				{!! Form::inputWithIcon('text', 'short_code', 'Short code', true, 'b-code') !!}

				<div class="small button-group no-gap">
					<a href="{{ url()->previous() }}" class="button clear">{{ __('back') }}</a>
					{!! Form::button(icon('b-save')." ".__('save'), ['type' => 'submit', 'class' => 'button']) !!}
				</div>

				{!! Form::close() !!}
			</fieldset>
		</div>
	</div>
@endsection
