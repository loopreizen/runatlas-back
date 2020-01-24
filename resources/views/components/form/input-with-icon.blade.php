<label>
@if ($required)
	@php $attributes['required'] = true; @endphp
	<span class="text alert">@icon('b-star-of-life')</span>
@endif
	{{ ucfirst(__($label)) ?? 'label' }}
	<div class="input-group">
		<span class="input-group-label">{!! icon($icon) !!}</span>
		{{ Form::input($type, $name, $value, array_merge(['class' => 'input-group-field', 'placeholder' => ucfirst(__($label)) ?? 'label'], $attributes)) }}
	</div>
</label>