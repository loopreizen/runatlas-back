@for ($i = 0; $i < floor($stars); $i++)
	<i class="text warning">@icon('b-star')</i>
@endfor
@if (substr($stars, -1) >= 5)
	<i class="text warning">@icon('b-star-half')</i>
@endif
@for ($i = 0; $i < floor(5-ceil($stars)); $i++)
	<i class="text warning">@icon('b-star-empty')</i>
@endfor