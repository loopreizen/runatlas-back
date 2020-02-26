@extends('bhr.layouts.custom')

@section('title')
	<h2>{{ $ambassador->fullname }}</h2>
@endsection

@section('breadcrumbs')
	{{-- expr --}}
@endsection

@section('title-navigation')
<div class="button-group small">
	<a href="{{ route('bhr-ambassadors-home', $wp->uuid) }}" class="button clear">@icon('b-arrow-left') {{ __('home') }}</a>
	<a href="{{ route('bhr-files-home', $ambassador->library_uuid) }}" class="button">@icon('b-folder') {{ __('files') }}</a>
	<a href="{{ route('bhr-ambassadors-edit', [$wp->uuid, $ambassador->uuid]) }}" class="button warning">@icon('b-pencil') {{ __('edit') }}</a>
</div>
@endsection

@section('content')
<div class="grid-x grid-padding-x">
	<div class="large-3 cell">
		<em>headshot</em><br>
		@if (!is_null($ambassador->images) && !is_null($ambassador->images->headshot))
			<img src="{{ asset('/storage'.$ambassador->images->headshot) }}" class="img-round" style="width: 100%;"> <br>
		@else
			<img src="http://placehold.it/500?text=Headshot+missing" class="img-round" style="width: 100%;"> <br>
		@endif
		
		<strong>Bio</strong> <br>
		{!! $ambassador->bio !!}

		@if (!is_null($ambassador->socials))
		<address>
			@foreach ($ambassador->socials as $key => $val)
				@if (!is_null($val))
					<a class="text charcoal" style="font-size: 24pt;" href="{{ $val }}">{!! icon('ra-'.$key) !!}</a>
				@endif
				
			@endforeach
		</address>
		@endif
	</div>
	<div class="large-9 cell">
		<div class="grid-x grid-padding-x">
			<div class="auto cell">
				<em>banner</em><br>
				@if (!is_null($ambassador->images) && !is_null($ambassador->images->headshot))
				<img src="{{ asset('/storage'.$ambassador->images->header) }}" style="width: 100%"><br>
				@else
				<img src="http://placehold.it/1920x500?text=Headshot+missing" style="width: 100%"><br>
				@endif
				<strong>Page Content</strong><br>
				{!! $ambassador->page_content !!}<br>
			</div>
		</div>
	</div>
</div>
@endsection
