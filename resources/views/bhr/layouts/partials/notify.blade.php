@if (session('info'))
	<div class="flash-message callout alert-callout-subtle primary" id="fm-info" data-closable>
		<h5><i class="fa fa-info-circle"></i> {{ __('yo') }}</h5>
		{{ session('info') }}
		<button class="close-button" aria-label="sluiten" type="button" data-close>
			<span aria-hidden="true">&times;</span>
		</button>
	</div>
@endif

@if (session('info_undo'))
	<div class="flash-message callout alert-callout-subtle primary" id="fm-info" data-closable>
		<h5><i class="fa fa-info-circle"></i> {{ __('yo') }}</h5>
		{!! session('info_undo') !!}
		<button class="close-button" aria-label="sluiten" type="button" data-close>
			<span aria-hidden="true">&times;</span>
		</button>
	</div>
@endif

@if (session('success'))
	<div class="flash-message callout alert-callout-subtle success" id="fm-success" data-closable>
		<h5><i class="fa fa-check-circle"></i> {{ __('success') }}</h5>
		{{ session('success') }}
		<button class="close-button" aria-label="sluiten" type="button" data-close>
			<span aria-hidden="true">&times;</span>
		</button>
	</div>
@endif

@if (session('warning'))
	<div class="flash-message callout alert-callout-subtle warning" id="fm-warning" data-closable>
		<h5><i class="fa fa-exclamation-triangle"></i> {{ __('warning') }}</h5>
		{{ session('warning') }}
		<button class="close-button" aria-label="sluiten" type="button" data-close>
			<span aria-hidden="true">&times;</span>
		</button>
	</div>
@endif

@isset ($errors)
    @if ($errors->any())
		<div class="flash-message callout alert-callout-subtle alert" id="fm-error" data-closable>
			<h5><i class="fa fa-times"></i> {{ __('errors found') }}!</h5>
			<ul class="no-bullet">
				@foreach ($errors->all() as $e)
					<li>{{ $e }}</li>
				@endforeach
			</ul>
			<button class="close-button" aria-label="sluiten" type="button" data-close>
				<span aria-hidden="true">&times;</span>
			</button>
		</div>
    @endif
@endisset