<label>
@if ($required)
	@php $attributes['required'] = true; @endphp
	<span class="text alert">@icon('b-star-of-life')</span>
@endif
	{{ ucfirst(__($label)) ?? 'label' }}
	{{ Form::input($type, $name, $value, array_merge(['placeholder' => ucfirst(__($label)) ?? 'label'], $attributes)) }}
</label>