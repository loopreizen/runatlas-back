@extends('bhr.layouts.formview')

@section('breadcrumbs')
@isset ($wp)
{{ Breadcrumbs::render('bhr-webprofiles-edit', $wp) }}
@else
{{ Breadcrumbs::render('bhr-webprofiles-create') }}
@endif
@endsection

@section('title')
@isset ($wp)
{{ ucfirst(__('editing :name', ['name' => $wp->name])) }}
@else
{{ ucfirst(__('creating a web profile')) }}
@endif
@endsection

@section('form')
	<div class="grid-x grid-padding-x">
		<div class="large-9 xlarge-6 cell">
			<fieldset class="fieldset">	
				@isset ($wp)
				{!! Form::model($wp, ['route' => ['bhr-webprofiles-update', $wp->uuid], 'method' => 'PUT']) !!}
				@else
				{!! Form::open(['route' => 'bhr-webprofiles-store', 'method' => 'POST']) !!}
				@endisset
				
				{!! Form::inputWithIcon('text', 'name', 'Name', true, 'h-book') !!}

				<div class="grid-x grid-padding-x  ">
					<div class="large-4 cell">
						{!! Form::zfInput('text', 'locale', 'Locale', true) !!}
					</div>
					<div class="large-4 cell">
						{!! Form::zfInput('text', 'code', 'Profile Code', true) !!}
					</div>
					<div class="large-4 cell">
						{!! Form::label('type', 'Profile Type') !!}
						{!! Form::select('type', [ 'full_domain' => __('full domain'), 'sub_domain' => __('sub domain') ], $wp->type ?? old('type'), ['required' => true]) !!}
					</div>
				</div>

				{!! Form::inputWithIcon('url', 'url', 'URL Website', false, 'h-globe') !!}

				{!! Form::label('top_five', 'Top Five') !!}
				{!! Form::textarea('top_five') !!}

				{!! Form::label('categories', 'Categories') !!}
				{!! Form::textarea('categories') !!}

				{!! Form::label('destination_spotlight', 'Destination Spotlight') !!}
				{!! Form::textarea('destination_spotlight') !!}

				{!! Form::inputWithIcon('text', 'default_title', 'Default title', false, 'h-globe') !!}

				{!! Form::label('default_description', 'Default description') !!}
				{!! Form::textarea('default_description', null, ['style' => 'height: 150px;']) !!}

				<div class="small button-group no-gap">
					<a href="{{ url()->previous() }}" class="button clear">{{ __('back') }}</a>
					{!! Form::button('<i class="fa fa-save"></i> '.__('save'), ['type' => 'submit', 'class' => 'button']) !!}
				</div>

				{!! Form::close() !!}
			</fieldset>
		</div>
	</div>
@endsection
