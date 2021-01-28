@extends('bhr.layouts.showview')

@section('title')
{{ $wp->name }}
@endsection

@section('title-navigation')
<div class="button-group">
	<a href="{{ route('bhr-webprofiles-home') }}" class="button clear">@icon('h-arrow-left') {{ __('home') }}</a>
	<a href="{{ route('bhr-webprofiles-edit', $wp->uuid) }}" class="button">@icon('h-pencil') {{ __('edit') }}</a>
</div>
@endsection

@section('breadcrumbs')
{{ Breadcrumbs::render('bhr-webprofiles-show', $wp) }}
@endsection

@section('content')
<div class="grid-x grid-padding-x">
	<div class="large-9 xlarge-6 cell">
		<fieldset class="fieldset">
			<div class="grid-x small-up-3">
				<div class="cell">
					<small>{{ __('code') }}</small> <br>
					{{ $wp->code }} <br>
					<small class="subheader">slug: {{ $wp->cleanname }}</small>
				</div>
				<div class="cell">
					<small>{{ __('profile type') }}</small> <br>
					<strong>{{ Str::title(str_replace('_', ' ', $wp->type)) }}</strong>
				</div>
				@if (!empty($wp->url))
				<div class="cell">
					<small>@icon('h-link') {{ strtoupper(__('url')) }}</small> <br>
					<a href="{{ $wp->url }}" target="_blank">{{ $wp->url }}</a>
				</div>
				@endif
			</div>

			<div class="grid-x grid-padding-x">
				<div class="cell auto">
					<small>logo</small> <br>
					<img src="http://placehold.it/600x200" alt="">
				</div>
			</div>
		</fieldset>
	</div>
</div>
@endsection
