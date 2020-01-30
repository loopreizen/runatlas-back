@extends('bhr.layouts.showview')

@section('title')
	{{ \Str::title($page->name) }}
@endsection

@section('breadcrumbs')
	{{ Breadcrumbs::render('bhr-pages-show', $page) }}
@endsection

@section('title-navigation')
<div class="button-group small">
	<a href="{{ route('bhr-pages-home', $wp->uuid) }}" class="button clear">@icon('b-arrow-left') {{ __('home') }}</a>
	<a href="{{ route('bhr-pages-edit', [$wp->uuid, $page->id]) }}" class="button">@icon('b-pencil') {{ __('edit') }}</a>
</div>
@endsection

@section('content')
	<div class="grid-x grid-padding-x">
		<div class="auto cell">
			<fieldset class="fieldset">
				<legend>Content</legend>

				{!! $page->content !!}
			</fieldset>
			
		</div>
	</div>
@endsection
