@extends('bhr.layouts.formview')

@section('breadcrumbs')
{{ Breadcrumbs::render('bhr-hotels-file', $hotel) }}
@endsection

@section('title')
	{{ ucfirst(__('Upload files for :name', ["name" => $hotel->name])) }}
	@section('title-nav')
		{{-- expr --}}
	@endsection
@endsection

@section('form')
<div class="grid-x grid-padding-x">
	<div class="large-3 cell">
		<fieldset class="fieldset">
			<legend>{{ ucfirst(__('the file to be uploaded')) }}</legend>
		{!! Form::open(['route' => ['bhr-hotels-upload', $d->uuid, $hotel->uuid], 'method' => 'PUT']) !!}

		{!! Form::label('file', ucfirst(__('the file'))) !!}
		{!! Form::file('file') !!}

		{!! Form::label('type', ucfirst(__('file type'))) !!}
		{!! Form::select('type', [ 'image' => __('image'), 'document' => __('document') ], $wp->type ?? old('type'), ['placeholder' => ucfirst(__('pick a type...')), 'required' => true]) !!}

		{!! Form::zfInput('text', 'name', 'File name') !!}

		{!! Form::close() !!}
		</fieldset>
	</div>
	<div class="auto cell">
		<h4 class="type-sideliner soft"><span>{{ ucfirst(__('files')) }}</span></h4>

		<h4 class="type-sideliner soft"><span>{{ ucfirst(__('images')) }}</span></h4>
	</div>
</div>
@endsection
