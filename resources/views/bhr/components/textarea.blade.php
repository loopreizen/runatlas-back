<label>@if(isset($required) && $required) <i class="fa fa-asterisk text-alert"></i> @endif {{ $label ?? 'Geen label.' }}
	<textarea name="{{ $name }}" id="{{ $name }}"
		@foreach ($attr as $k => $v)
			{{ $k }}="{{ $v }}"
		@endforeach>{{ old($name, $value ?? NULL) }}</textarea>
</label>