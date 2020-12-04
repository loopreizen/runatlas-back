@extends('bhr.layouts.formview')

@section('title')
    @isset($media)
    {{	ucfirst(__('edit :name', ['name' => $media->name])) }}
    @else
    {{	ucfirst(__('new media for :model', ['model' => $model])) }}
    @endisset
@endsection

@section('breadcrumbs')
	@isset ($media)
		{{ Breadcrumbs::render('bhr-media-edit', $media) }}
    @else
        {{-- {{ Breadcrumbs::render('bhr-media-create', $model, 'new') }} --}}
	@endisset
@endsection

@section('form')
    <a href="{{ url()->previous() }}" class="button secondary">@icon('b-arrow-left') Terug</a>
    @isset($media)
    {!! Form::model($media, ['route' => ['bhr-media-update', $media->id], 'method' => 'PUT', 'files' => true]) !!}
    @else
    {!! Form::open(['route' => ['bhr-media-store'], 'method' => 'POST', 'files' => true]) !!}
    {!! Form::hidden('model', request()->model) !!}
    @endisset

    <div class="grid-x grid-padding-x">
        <div class="cell large-6">
            <fieldset class="fieldset">
                <legend>File info</legend>

                <div class="grid-x grid-padding-x">
                    <div class="cell small-6">
                        {!! Form::zfInput('text', 'name', 'Name of the file', true) !!}

                        <div class="grid-x grid-padding-x">
                            <div class="cell auto">
                                {!! Form::label('type', ucfirst(__('file type'))) !!}
                                {!! Form::select('type', [
                                    'image' => "image",
                                    'document' => "document"
                                ]) !!}
                            </div>
                            <div class="cell auto">
                                {!! Form::label('preset', ucfirst(__('preset (img only)'))) !!}
                                {!! Form::select('preset', $preset_options, request()->preset) !!}
                            </div>
                        </div>

                        {!! Form::zfInput('text', 'alt_text', 'Alternative text for file') !!}
                        {!! Form::button(icon('b-save')." ".__('save'), ['type' => 'submit', 'class' => 'button']) !!}
                    </div>

                    <div class="cell small-6">
                        <fieldset class="fieldset">
                            <legend>File to be uploaded</legend>
                            {!! Form::file('file') !!}
                        </fieldset>
                    </div>
                    
                    
                </div>
            </fieldset>
        </div>
    </div>

    {!! Form::close() !!}
@endsection