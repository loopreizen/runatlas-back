@extends('bhr.layouts.formview')

@section('breadcrumbs')
@isset ($airport)
{{ Breadcrumbs::render('bhr-airports-edit', $airport) }}
@else
{{ Breadcrumbs::render('bhr-airports-create', $wp) }}
@endif
@endsection

@section('title')
@isset ($airport)
{{ ucfirst(__('editing :name', ['name' => $airport->name])) }}
@else
{{ ucfirst(__('creating an airport')) }}
@endif
@endsection

@section('form')
	<div class="grid-x grid-padding-x">
		<div class="large-9 xlarge-6 cell">
			<fieldset class="fieldset">	
				@isset ($airport)
				{!! Form::model($airport, ['route' => ['bhr-airports-update', $wp->uuid, $airport->uuid], 'method' => 'PUT']) !!}
				@else
				{!! Form::open(['route' => ['bhr-airports-store', $wp->uuid], 'method' => 'POST']) !!}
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

				{!! Form::inputWithIcon('text', 'address', 'Address', true, 'b-map-marker') !!}

				{!! Form::label('description', 'Description') !!}
				{!! Form::textarea('description') !!}

				<div class="small button-group no-gap">
					<a href="{{ url()->previous() }}" class="button clear">{{ __('back') }}</a>
					{!! Form::button(icon('b-save')." ".__('save'), ['type' => 'submit', 'class' => 'button']) !!}
				</div>

				{!! Form::close() !!}
			</fieldset>
		</div>
	</div>
@endsection
