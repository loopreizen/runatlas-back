@extends('bhr.layouts.formview')

@section('breadcrumbs')
	@isset ($file)
	{{ Breadcrumbs::render('bhr-files-edit', $file) }}
	@else
	{{ Breadcrumbs::render('bhr-files-create', $lib) }}
	@endisset
@endsection

@section('title')
	@isset ($file)
	Edit {{ $file->name }} in {{ $lib->of->name }}
	@else
	Upload file for {{ $lib->of->name }}
	@endisset
@endsection

@section('form')
	<div class="grid-x grid-padding-x">
		<div class="large-4 cell">
			<fieldset class="fieldset">
				<legend>Basic</legend>
				@isset ($file)
				{!! Form::model($file, ['route' => ['bhr-files-update', $lib->uuid, $file->uuid], 'method' => 'PUT', 'files' => true]) !!}
				@else
				{!! Form::open(['route' => ['bhr-files-store', $lib->uuid], 'method' => 'POST', 'files' => true]) !!}
				@endisset
				
				{!! Form::zfInput('text', 'name', ucfirst(__('file name')), true) !!}

				{!! Form::label('file', ucfirst(__('the file'))) !!}
				{!! Form::file('file') !!}

				<div class="grid-x grid-padding-x">
					<div class="auto cell">
						{!! Form::label('category', ucfirst(__('category'))) !!}
						{!! Form::select('category', [
							null => ucfirst(__('choose the file category')).'...', 
							'doc' => ucfirst(__('document')), 
							'img' => ucfirst(__('image'))
						]) !!}
					</div>
					<div class="auto cell">
						{!! Form::label('optimized_for', ucfirst(__('optimized for (img only)'))) !!}
						{!! Form::select('optimized_for', [
							null => ucfirst(__('what is the file used for')).'...', "Destination" => [
								'slider' => ucfirst(__('destination slider')),
								'header' => ucfirst(__('destination header')),
								'display' => ucfirst(__('destination display')),
								'teaser' => ucfirst(__('destination teaser')),
							],
							null => ucfirst(__('what is the file used for')).'...', "Ambassador" => [
								'header' => ucfirst(__('ambassador header')),
								'square' => ucfirst(__('ambassador headshot')),
							],
							null => ucfirst(__('what is the file used for')).'...', "Arrangement" => [
								'slide' => ucfirst(__('arrangement slide')),
							],
							null => ucfirst(__('what is the file used for')).'...', "Hotel" => [
								'hotel' => ucfirst(__('hotel image')),
							],
							null => ucfirst(__('what is the file used for')).'...', "Distance" => [
								'card_image' => ucfirst(__('card image')),
								'square' => ucfirst(__('front image')),
							],
						]) !!}
					</div>
				</div>

				{!! Form::zfInput('text', 'description', ucfirst(__('description'))) !!}

				<div class="small button-group no-gap">
					<a href="{{ url()->previous() }}" class="button clear">{{ __('back') }}</a>
					{!! Form::button(icon('b-save')." ".__('save'), ['type' => 'submit', 'class' => 'button']) !!}
				</div>

				{!! Form::close() !!}
			</fieldset>
		</div>
		<div class="large-8 cell">
			
		</div>
	</div>
@endsection
