@extends('bhr.layouts.formview')

@section('breadcrumbs')
	{{-- expr --}}
@endsection

@section('title')
	Edit {{ $file->name }} in {{ $lib->of->name }}
@endsection

@section('form')
	<div class="grid-x grid-padding-x">
		<div class="large-4 cell">
			<fieldset class="fieldset">
				<legend>Basic</legend>
				{!! Form::open(['route' => ['bhr-files-store', $lib->uuid], 'method' => 'POST', 'files' => true]) !!}

				{!! Form::label('file', ucfirst(__('the file'))) !!}
				{!! Form::file('file') !!}

				{!! Form::label('category', ucfirst(__('category'))) !!}
				{!! Form::select('category', [
					null => ucfirst(__('choose the file category')).'...', 
					'doc' => ucfirst(__('document')), 
					'img' => ucfirst(__('image'))
				]) !!}

				{!! Form::label('optimized_for', ucfirst(__('optimized for'))) !!}
				{!! Form::select('optimized_for', [
					null => ucfirst(__('what is the file used for')).'...', 
					ucfirst(__('Hotel')) => [
						'slider' => ucfirst(__('slider')),
						'header' => ucfirst(__('header')),
						'display' => ucfirst(__('display')),
					],
					ucfirst(__('Destination')) => [
						'slider' => ucfirst(__('slider')),
						'header' => ucfirst(__('header')),
						'display' => ucfirst(__('display')),
					],
				]) !!}

				{!! Form::zfInput('text', 'name', ucfirst(__('file name')), true) !!}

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
