<ol class="progress-indicator">
  <li class="{{ $step === 1 ? 'is-current' : '' }} {{ $step > 1 ? 'is-complete' : '' }}" data-step="1">
  	@desktop
	<span>Arrangement</span>
	@enddesktop
  </li>
  <li class="{{ $step === 2 ? 'is-current' : '' }} {{ $step > 2 ? 'is-complete' : '' }}" data-step="2">
  	@desktop
	<span>Travelers</span>
	@enddesktop
  <li class="{{ $step === 3 ? 'is-current' : '' }} {{ $step > 3 ? 'is-complete' : '' }}" data-step="3">
    @desktop
  <span>Insurance</span>
  @enddesktop
  </li>
  <li class="{{ $step === 4 ? 'is-current' : '' }} {{ $step > 4 ? 'is-complete' : '' }}" data-step="4">
  	@desktop
	<span>Correspondence</span>
	@enddesktop
  </li>
  <li class="{{ $step === 5 ? 'is-complete' : '' }}" data-step="5">
  	@desktop
	<span>Booked</span>
	@enddesktop
  </li>
</ol>