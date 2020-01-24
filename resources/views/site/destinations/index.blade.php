@extends('site.layouts.app')

@push('style')
	<style type="text/css">
		.borderless-input{
			border: none;
		}
		.borderless-input:active{
			border: none;
			outline:none;
			box-shadow: none;
		}
		.borderless-input:focus{
			border: none;
			outline:none;
			box-shadow: none;
		}
	</style>
@endpush

@push('script')
	<script type="text/javascript">
		
	</script>
@endpush

@section('body')
<div class="grid-container">
	<div class="grid-x grid-padding-x grid-padding-y">
		<div class="auto cell">
			<div class="grid-x grid-padding-x grid-padding-y">
				<div class="large-3 cell">
					@include('site.layouts.partials.left-filter')
				</div>
				<div class="large-9 cell">
					<div class="grid-x grid-padding-y">
						<div class="large-9 cell">
							<nav aria-label="You are here:" role="navigation">
							  <ul class="breadcrumbs">
							    <li><a href="#">Home</a></li>
							    <li><a href="#">Features</a></li>
							    <li class="disabled">Gene Splicing</li>
							    <li>
							      <span class="show-for-sr">Current: </span> Cloning
							    </li>
							  </ul>
							</nav>
							<h4>{{ ucfirst(__('all destinations')) }} <span class="label hollow charcoal">69 reizen</span></h4>
						</div>
						<div class="large-3 cell">
							<label>Sorteren op
								<select id="sort" name="sort" class="borderless-input" onchange="set_sort(this.value);">
									<option value="name">Naam</option>
								</select>
							</label>
						</div>
					</div>

					<div class="grid-x grid-padding-x grid-padding-y large-up-2">
						@foreach ($destinations as $d) 

						<div class="cell">
							<div class="flip-card card" ontouchstart="this.classList.toggle('hover');">
								<div class="flip-card-inner">
									<div class="flip-card-front" style="background: url({{ ($d->images->display ?? false) ? asset('storage'.$d->images->display) : 'https://images.pexels.com/photos/179124/pexels-photo-179124.jpeg?w=940&h=650&auto=compress&cs=tinysrg' }}) 0 0 no-repeat;">
										<div class="label secondary">populair</div>
										<span>
											{{ $d->name }}
										</span>
									</div>
									<div class="flip-card-back" style="background: url({{ ($d->images->display ?? false) ? asset('storage'.$d->images->display) : 'https://images.pexels.com/photos/179124/pexels-photo-179124.jpeg?w=940&h=650&auto=compress&cs=tinysrg' }}) 0 0 no-repeat;">
										<div class="wrapper">
											<div class="grid-x grid-padding-x">
												<div class="auto cell">
													<span class="flip-card-back-title">{{ $d->name }}</span>
													<br>

													<b>{{ ucfirst(__('available dates')) }}</b><br>
													@foreach ($d->arrangements->unique('departure_date') as $arrangement)
														{{ $arrangement->departure_date }}@if (!$loop->last),@endif
													@endforeach
												</div>
												<div class="auto cell">
													<a href="{{ route('site-destinations-show', $d->cleanname) }}" class="button">{{ __('check it out') }} @icon('b-arrow-right')</a>
													<br>

													<b>{{ ucfirst(__('distances')) }}</b><br>
													@foreach ($d->arrangements as $a)
														@foreach ($a->distances->unique('length') as $distance)
															{{ $distance->length }}@if (!$loop->last),@endif
														@endforeach
													@endforeach
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>

						@endforeach
					</div>

				</div>
			</div>
		</div>
	</div>
</div>
@endsection

@push('script')
	<script type="text/javascript">
		function set_sort(value){
			console.log(value);
			return window.location = "{{ route('site-destinations-home') }}?s="+value
		}

	</script>
@endpush