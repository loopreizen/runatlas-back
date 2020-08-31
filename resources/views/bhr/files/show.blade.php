@extends('bhr.layouts.custom')

@section('breadcrumbs')
	{{ Breadcrumbs::render('bhr-files-show', $file) }}
@endsection

@section('title')
	{{ ucfirst(__('view :name', ['name' => $file->name])) }}
@endsection

@section('title-navigation')
<div class="button-group small">
	<a href="{{ route('bhr-files-home', $lib->uuid) }}" class="button clear">@icon('b-arrow-left') {{ __('home') }}</a>
	<a href="{{ route('bhr-files-edit', [$lib->uuid, $file->uuid]) }}" class="button">@icon('b-pencil') {{ __('edit') }}</a>
</div>
@endsection

@section('content')
	<div class="grid-x grid-padding-x">
		<div class="large-4 cell">
			<fieldset class="fieldset">
				<legend>File info</legend>
				<div class="grid-x grid-padding-x">
					<div class="auto cell">
						<dl class="dl">
							<dt>file name</dt>
							<dd>{{ $file->name }}</dd>
							<dt>original name</dt>
							<dd>{{ $file->original_name }}</dd>
						</dl>
					</div>
					<div class="auto cell">
						<dl class="dl">
							<dt>file type</dt>
							<dd>{{ $file->mime_type }}</dd>
							<dt>file size</dt>
							<dd>{{ number_format(($file->size/1024), 2) }} KB</dd>
						</dl>
					</div>
				</div>
				<dl class="dl">
					<dt>file path</dt>
					<dd>
						/storage{{ $file->path }} <br>
						<small class="subheader">{{ asset('/storage'.$file->path) }}</small>
					</dd>
					<dt>file description</dt>
					<dd>{{ $file->description }}</dd>
					<dt>file optimized for</dt>
					<dd>{{ $file->optimized_for }}</dd>
				</dl>
			</fieldset>
		</div>
		<div class="large-8 cell">
			<fieldset class="fieldset">
				<legend>File</legend>

				@switch($file->category)
				    @case('doc')
				        <iframe src="{{ asset('/storage'.$file->path) }}" style="min-height: 650px; width: 100%; "></iframe>
				        @break
				
				    @default
				    <img src="{{ asset('/storage'.$file->path) }}" alt="{{ $file->description }}" class="float-center">
				@endswitch
			</fieldset>			
			
		</div>
	</div>
	
@endsection
