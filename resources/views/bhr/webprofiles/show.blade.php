@extends('bhr.layouts.showview')

@section('title')
{{ ucfirst(__('view :name', ['name' => $wp->name])) }}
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
			<legend>{{ ucfirst(__('basic')) }}</legend>
			<div class="grid-x">
				<div class="large-6 cell">
					<dl class="dl">
						<dt>{{ __('name') }}</dt>
						<dd>
							{{ $wp->name }}({{ $wp->code }}) <br>
							<small class="subheader">{{ $wp->cleanname }}</small>
						</dd>
						<dt>{{ __('profile type') }}</dt>
						<dd>{{ Str::title(str_replace('_', ' ', $wp->type)) }}</dd>
						@if (!empty($wp->url))
						<dt>{{ strtoupper(__('url')) }}</dt>
						<dd>
							<a href="{{ $wp->url }}" target="_blank">@icon('h-link') link</a>
						</dd>
						@endif
						
					</dl>
				</div>
				<div class="large-6 cell">
					<dl class="dl">
						<dt>{{ __('top five') }}</dt>
						<dd>
							{{ $wp->top_five }}
						</dd>
						<dt>{{ __('categories') }}</dt>
						<dd>{{ $wp->categories }}</dd>
						<dt></dt>
					</dl>
				</div>
			</div>
		</fieldset>
	</div>
</div>
@endsection
