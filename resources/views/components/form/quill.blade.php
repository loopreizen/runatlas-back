<div class="quill-editor">
	{!! Form::label($name, ucfirst(__($label ?? $name))) !!}
	<div id="{{ $name }}_quill">
		@if (!is_null($value))
			{!! $value !!}
		@endif
	</div>
	{!! Form::hidden($name, $value ?? null) !!}
</div>