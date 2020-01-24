<label>@if(isset($required) && $required) <i class="fa fa-asterisk text alert"></i> @endif {{ $label ?? 'label' }}
	<select name="{{ $name }}"
	@isset ($attr)
	    @foreach ($attr as $k => $v)
	    	{{ $k }}="{{ $v ?? ''}}"
	    @endforeach
	@endisset>
		<option value="">{{ ucfirst(__('Please make a selection')) }}</option>
		@foreach ($opts as $key => $val)
			@if (isset($value) && is_array($value))
				<option value="{{ $key }}"
				@foreach ($value as $v)
					{{ ($v['id'] == $key) ? 'selected="true"' : null }}
				@endforeach>{{ $val }}</option>
			@else
				<option value="{{ $key }}" {{ old($name, $value ?? '') == $key ? 'selected="true"' : null }}>{{ $val }}</option>
			@endif	
		@endforeach
	</select>
</label>