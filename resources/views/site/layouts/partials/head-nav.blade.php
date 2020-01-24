{{-- NAVIGATION --}}
<nav class="title-bar" id="small-head-nav" data-responsive-toggle="head-nav" data-hide-for="medium">
	<div class="title-bar-left">
		<a href="{{ route('home') }}"><img class="logo" src="{{ asset('/storage/images/layouts/logo.png') }}"></a>
	</div>
	<div class="title-bar-right">
	<button class="menu-icon" type="button" data-toggle="head-nav"></button>
	</div>
</nav>

<nav class="top-bar" id="head-nav">
	<div class="top-bar-left">
		<ul class="menu medium-horizontal dropdown menu" data-responsive-menu="accordion medium-dropdown">
			<li class="show-for-medium">
				<a href="{{ route('home') }}"><img src="{{ asset('storage/images/layouts/logo.png') }}" style="width: 175px;"></a>
			</li>
		</ul>
	</div>
	<div class="top-bar-right">
		<ul class="menu medium-horizontal dropdown menu" data-responsive-menu="accordion medium-dropdown background-white">
			<li><a class="button clear charcoal" href="{{ route('site-ambassadors-home') }}">Ambassadors</a></li>
			<li><a class="button clear charcoal" href="{{ route('site-destinations-home') }}">Destinations</a></li>
			<li><a class="button clear charcoal" href="#">Over ons</a></li>
			<li><a class="button clear charcoal" href="#">Wie zijn wij?</a></li>
			<li><a class="button clear charcoal" href="#">Services</a></li>
			<li><a class="button clear charcoal" href="#">Disney special</a></li>
			<li class="dropdown">
				<a class="text charcoal" href="#">NL</a>
				<ul class="menu dropdown">
					<li><a href="#" class="button clear charcoal">BE</a></li>
					<li><a href="#" class="button clear charcoal">DE</a></li>
				</ul>
			</li>
{{-- 			<li><input type="search" name="search" placeholder="{{ __('search') }}"></li> --}}
			<li><a class="button" href="#"><strong>@icon('b-call') Bel ons</strong></a></li>
		</ul>
	</div>
</nav>