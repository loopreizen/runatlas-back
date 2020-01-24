<div class="trip-card">
	<div class="trip-card-name">
		{{ $data->name ?? 'Marathon' }}<br>
		<div class="stat text white">
			{{ $data->package->name ?? '' }}
		</div>
	</div>
	<div class="trip-card-price">
		{{ __('from') }}
		<div class="stat">€ 123</div>
	</div>
	<div class="trip-card-image">
		<img src="http://www.visitgreece.gr/deployedFiles/StaticFiles/Photos/Generic%20Contents/Ellada/Athina/athens_acropolis_560.jpg">
	</div>
	<div class="trip-card-progress-bar">
		<div class="progress" role="progressbar" tabindex="0" aria-valuenow="25" aria-valuemin="0" aria-valuetext="{{ $data->length ?? '42.2 KM'  }}" aria-valuemax="100">
		  <span class="progress-meter" style="width: 100%">
		    <p class="progress-meter-text">{{ $data->length ?? '42.2 KM' }}</p>
		  </span>
		</div>
	</div>
	<div class="trip-card-info">
		<div class="clearfix">
			<div class="float-left">
				<strong>{{ ucfirst(__('event')) }}</strong> <br>
				<strong>{{ ucfirst(__('deadline')) }}</strong>
			</div>
			<div class="float-right">
				{{ $data->package->event_date ?? 'TBA' }} <br>
				{{ $data->package->deadline ?? 'TBA' }}
			</div>
		</div>
	</div>
	<div class="trip-card-button">
		<a href="#" class="button cta expanded">{{ ucfirst(__('check out the trip')) }}</a>
	</div>
</div>