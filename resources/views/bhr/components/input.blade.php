@isset ($icon)

<label>@if(isset($required) && $required) <i class="fa fa-asterisk text alert"></i> @endif {{ $label ?? 'label' }}
	<div class="input-group">
		<span class="input-group-label"><i class="fa fa-{{ $icon }}"></i></span>
		<input type="{{ $type ?? 'text' }}" name="{{ $name ?? 'name' }}" class="input-group-field" value="{{ old($name ?? 'name', $value ?? '') }}" placeholder="{{ "Fill in a value $label" ?? 'Fill in a value' }}" 
		@isset ($attr)
		    @foreach ($attr as $k => $v)
		    	{{ $k }}="{{ $v ?? ''}}"
		    @endforeach
		@endisset>
	</div>
</label>
    
@else

<label>@if(isset($required) && $required) <i class="fa fa-asterisk text alert"></i> @endif {{ $label ?? 'label' }}
	<input type="{{ $type ?? 'text' }}" name="{{ $name ?? 'name' }}" value="{{ old($name ?? 'name', $value ?? '') }}" placeholder="{{ $label ?? "Fill in a value" }}"
	@isset ($attr)
	    @foreach ($attr as $k => $v)
	    	{{ $k }}="{{ $v ?? ''}}"
	    @endforeach
	@endisset>
</label>

@endisset