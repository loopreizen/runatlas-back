<input type="text" name="zoeken" class="borderless-input" placeholder="zoeken op locatie">
<hr>
<ul class="vertical menu accordion-menu" data-accordion-menu>
    <li>
        <a href="#" class="is-active">{{ ucfirst(__('country')) }}</a>
        <ul class="menu vertical nested is-active">
        	@foreach ($countries as $country)
    		<li class="{{ request('c') === $country->country ? 'is-active' : '' }}"><a href="{{ route('site-destinations-home', ['c' => $country->country]) }}">{{ $country->country }} <div class="float-right label hollow {{ request('c') === $country->country ? 'ghost' : 'charcoal' }}">{{-- $destinations->countDestinationsInCountry($country->country) --}}N</div></a></li>
        	@endforeach
        </ul>
    </li>
    <li><a href="#">{{ ucfirst(__('distance')) }}</a></li>
    <li><a href="#">{{ ucfirst(__('date')) }}</a></li>
</ul>