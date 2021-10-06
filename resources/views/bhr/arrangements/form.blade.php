@extends('bhr.layouts.formview')

@section('title')
	@isset ($arrangement)
		{{	ucfirst(__('edit arrangement for :profile > :name', ['profile' => $arrangement->webprofile->name ?? "Nameless", 'name' => $d->name])) }}
	@else
		@if (!is_null($d))
		{{	ucfirst(__('new arrangement for :profile > :name', ['profile' => $wp->name ?? "Nameless", 'name' => $d->name])) }}
			@else
		{{	ucfirst(__('new arrangement for :profile', ['profile' => $wp->name ?? "Nameless"])) }}
		@endif
	@endisset
@endsection

@section('breadcrumbs')
	@isset ($arrangement)
		{{ Breadcrumbs::render('bhr-arrangements-edit', $arrangement) }}
    @else
		@if (!is_null($d))
		{{ Breadcrumbs::render('bhr-arrangements-destination-create', $wp, $d) }}
		@else
		{{ Breadcrumbs::render('bhr-arrangements-create', $wp) }}
		@endif
	@endisset
@endsection

@section('form')
@isset($arrangement)
{!! Form::model($arrangement, ['route' => ['bhr-arrangements-update', $wp->uuid, $arrangement->uuid], 'method' => 'PUT']) !!}
@else
{!! Form::open(['route' => ['bhr-arrangements-store', $wp->uuid], 'method' => 'POST']) !!}
@endisset
	<div class="grid-x grid-padding-x grid-padding-y" id="core-information" style="border-bottom: 1px solid #cacaca">
		<div class="cell large-3">
			<h4 class="subheader">Base info</h4>
			<p class="lead">Basic information about the trip</p>
		</div>
		<div class="cell large-9">
			<fieldset class="fieldset" style="margin-bottom: 0px;">
				<div class="grid-x grid-padding-x">
					<div class="cell large-6">
                        {!! Form::zfInput('text', 'name', 'Name of the event', true) !!}

						<div class="grid-x grid-padding-y grid-margin-y">
							<div class="cell auto">
								{!! Form::label('bas_supplier_code', ucfirst(__('bas supplier'))) !!}
								{!! Form::select('bas_supplier_code', $bas_suppliers, $arrangement->bas_supplier_code ?? null, ['placeholder' => ucfirst('select a supplier').'...', 'class' => 'select2']) !!}
							</div>
						</div>
						<br>
						
						<div class="grid-x grid-padding-x large-up-2">
							<div class="cell">
								{!! Form::inputWithIcon('number', 'price', 'Price for bib', true, 'b-euro', null, ['step' => '0.01', 'min' => '0']) !!}
							</div>
							<div class="cell">
								{!! Form::inputWithIcon('date', 'event_date', 'Date of the event', true, 'b-calendar', null) !!}
							</div>
							<div class="cell">
								{!! Form::inputWithIcon('time', 'event_time', 'Starts at', true, 'b-clock', null) !!}
							</div>
							<div class="cell">
								{!! Form::inputWithIcon('time', 'time_limit', 'Time limit', true, 'b-clock', null) !!}
							</div>
						</div>
							
                        <div class="grid-x grid-padding-x large-up-2">
                            <div class="cell">
                                {!! Form::label('destination_uuid', ucfirst(__('destination'))) !!}
                                {!! Form::select('destination_uuid', $des_selection, $d->uuid ?? "", ['placeholder' => ucfirst(__('select a destination')).'...', 'class' => 'select2']) !!}
                            </div>
                            <div class="cell">
                                {!! Form::label('distance_uuid', ucfirst(__('distance'))) !!}
                                {!! Form::select('distance_uuid', $dis_selection, $l->uuid ?? "", ['placeholder' => ucfirst(__('select a distance')).'...', 'class' => 'select2']) !!}
                            </div>
						</div>
						<br>
						<h6>Status</h6>
						<div class="grid-x grid-padding-x">
							<div class="cell auto">
								<ul class="menu vertical">
									<li>{!! Form::zfCheckbox('concept', 'concept') !!}</li>
									<li>{!! Form::zfCheckbox('cancelled', 'cancelled') !!}</li>
									<li>{!! Form::zfCheckbox('offline', 'offline') !!}</li>
									<li>{!! Form::zfCheckbox('pre_sign_up', 'pre sign-up') !!}</li>
									<li>{!! Form::zfCheckbox('sold_out', 'sold out') !!}</li>
									<li>{!! Form::zfCheckbox('on_request', 'on request') !!}</li>
									<li>{!! Form::zfCheckbox('res_booking_active', 'Res Booking') !!}</li>
								</ul>
							</div>
							<div class="cell auto">
								<ul class="menu vertical">
									<li>{!! Form::zfCheckbox('allotment', 'allotment') !!}</li>
									<li>{!! Form::zfCheckbox('limited', 'limited') !!}</li>
									<li>{!! Form::zfCheckbox('no_date_known', 'no date known (NOT IN USE YET)') !!}</li>
									<li>{!! Form::zfCheckbox('spotlight', 'spotlight') !!}</li>
								</ul>
							</div>
						</div>
					</div>
					<div class="cell large-6">
                        <div class="grid-x grid-padding-x">
                            <div class="cell auto">
                                
                            </div>
                        </div>

						<div style="padding: 0 0 1.25rem 0;">{!! Form::quill('including', null, $arrangement->including ?? null) !!}</div>
						<div style="padding: 1.25rem 0;">{!! Form::quill('excluding', null, $arrangement->excluding ?? null) !!}</div>
						<p>Shirt <span style="font-weight: bold" class="text alert">EXCLUDED?</span></p>
						{!! Form::zfCheckbox('shirt_excluded', 'Exclude shirt') !!}
					</div>
				</div>
			</fieldset>
            <div class="fieldset-footer" style="background-color:#eee; margin-top: 0px; border: 1px solid #cacaca; border-top: 0px;">
                <div class="clearfix">
                    <div class="float-right">
                        <button class="button" type="submit" style="margin: 1.1rem;">Save</button>
                    </div>
                </div>
            </div>
		</div>
	</div>

	<div class="grid-x grid-padding-x grid-padding-y" id="date-and-time" style="border-bottom: 1px solid #cacaca">
		<div class="cell large-3">
			<h4 class="subheader">@icon('b-calendar') Date & Time</h4>
			<p class="lead">Basic information about the trip</p>
		</div>
		<div class="cell large-9">
			<fieldset class="fieldset" style="margin-bottom: 0px;">
				<div class="grid-x grid-padding-x">
					<div class="cell auto">
						<div class="grid-x grid-padding-x large-up-4">
							<div class="cell">
								{!! Form::inputWithIcon('date', 'departure_date', ucfirst(__('date of departure')), true, 'b-luggage') !!}
							</div>
							<div class="cell">
								{!! Form::inputWithIcon('date', 'homecoming_date', ucfirst(__('date of homecoming')), true, 'b-home') !!}
							</div>
{{-- 							<div class="cell">
								{!! Form::inputWithIcon('date', 'bookable_from_date', ucfirst(__('Bookable from')), true, 'b-calendar') !!}
							</div> --}}
							{{-- <div class="cell">
								{!! Form::inputWithIcon('date', 'bookable_till_date', ucfirst(__('bookable till')), true, 'b-calendar') !!}
							</div> --}}
							<div class="cell">
								{!! Form::inputWithIcon('date', 'deadline', 'Booking deadline', true, 'b-calendar') !!}
							</div>
						</div>
						
					</div>
				</div>
			</fieldset>

            <div class="fieldset-footer" style="background-color:#eee; margin-top: 0px; border: 1px solid #cacaca; border-top: 0px;">
                <div class="clearfix">
                    <div class="float-right">
                        <button class="button" type="submit" style="margin: 1.1rem;">Save</button>
                    </div>
                </div>
            </div>
		</div>
	</div>

	<div class="grid-x grid-padding-x grid-padding-y" id="date-and-time" style="border-bottom: 1px solid #cacaca">
		<div class="cell large-3">
			<h4 class="subheader">@icon('b-ticket') Bibs Only</h4>
			<p class="lead">Use this section if you want the bibs only route of the booking flow</p>
		</div>
		<div class="cell large-9">
			<fieldset class="fieldset" style="margin-bottom: 0px;">
				<div class="grid-x grid-padding-x grid-padding-y">
					<div class="cell auto">{!! Form::zfCheckbox('bibs_only_active', 'Use bibs only route?') !!}</div>		
				</div>
				<div class="grid-x grid-padding-x">
					<div class="cell auto">
						<div class="grid-x grid-padding-x large-up-4">
							<div class="cell">
								{!! Form::inputWithIcon('number', 'bibs_only_runner_price', ucfirst(__('price for a runner')), false, 'b-euro') !!}
							</div>
							<div class="cell">
								{!! Form::inputWithIcon('number', 'bibs_only_supporter_price', ucfirst(__('price for a supporter')), false, 'b-euro') !!}
							</div>
							<div class="cell">
								{!! Form::inputWithIcon('number', 'bibs_only_kid_supporter_price', ucfirst(__('price for a kid supporter')), false, 'b-euro') !!}
							</div>
						</div>						
					</div>
				</div>
				<div class="grid-x grid-padding-x">
					<div class="cell auto">
						<div class="grid-x grid-padding-x large-up-3">
							<div class="cell">
								{!! Form::quill('bibs_only_including', null, $arrangement->bibs_only_including ?? null) !!}
							</div>
							<div class="cell">
								{!! Form::quill('bibs_only_excluding', null, $arrangement->bibs_only_excluding ?? null) !!}
							</div>
							<div class="cell">
								{!! Form::quill('bibs_only_description', null, $arrangement->bibs_only_description ?? null) !!}
							</div>
						</div>						
					</div>
				</div>
			</fieldset>

            <div class="fieldset-footer" style="background-color:#eee; margin-top: 0px; border: 1px solid #cacaca; border-top: 0px;">
                <div class="clearfix">
                    <div class="float-right">
                        <button class="button" type="submit" style="margin: 1.1rem;">Save</button>
                    </div>
                </div>
            </div>
		</div>
	</div>

	<div class="grid-x grid-padding-x grid-padding-y" id="addresses" style="border-bottom: 1px solid #cacaca">
		<div class="cell large-3">
			<h4 class="subheader">@icon('b-map') Addresses</h4>
			<p class="lead">Basic information about the trip</p>
		</div>
		<div class="cell large-9">
			<fieldset class="fieldset" style="margin-bottom: 0px;">
				<div class="grid-x grid-padding-x">
					<div class="auto cell">
						{!! Form::inputWithIcon('text', 'start_address', 'address start location', true, 'b-map-marker', $arrangement->start_address ?? null) !!}
					</div>
					<div class="auto cell">
						{!! Form::inputWithIcon('text', 'finish_address', 'address finish location', true, 'b-map-marker', $arrangement->finish_address ?? null) !!}
					</div>
				</div>

				{!! Form::inputWithIcon('text', 'expo_address', 'address expo', true, 'b-map-marker') !!}
			</fieldset>

            <div class="fieldset-footer" style="background-color:#eee; margin-top: 0px; border: 1px solid #cacaca; border-top: 0px;">
                <div class="clearfix">
                    <div class="float-right">
                        <button class="button" type="submit" style="margin: 1.1rem;">Save</button>
                    </div>
                </div>
            </div>
		</div>
	</div>

	<div class="grid-x grid-padding-x grid-padding-y" id="images" style="border-bottom: 1px solid #cacaca;">
		<div class="cell large-3">
			<h4 class="subheader">@icon('b-picture') Images</h4>
			<p class="lead">Basic information about the trip</p>
			<a href="{{ route('bhr-media-home') }}">@icon('b-folder') {{ __('files') }}</a>
		</div>
		<div class="cell large-9">
			<fieldset class="fieldset" style="margin-bottom: 0px;">
				<div class="grid-x grid-padding-x grid-padding-y">
					<div class="cell auto">
						<label>@icon('b-picture') {{ ucfirst(__('header')) }}
						{!! Form::select('images[header]', $headers, $arrangement->images->header ?? null, ['class' => 'select2']) !!}
						</label>
					</div>
					<div class="cell auto">
						<label>@icon('b-picture') {{ ucfirst(__('square')) }}
						{!! Form::select('images[square]', $squares, $arrangement->images->square ?? null, ['class' => 'select2']) !!}
						</label>
					</div>
					<div class="cell auto">
						<label>@icon('b-picture') {{ ucfirst(__('card')) }}
						{!! Form::select('images[spotlight-card]', $cards, $arrangement->images->{"spotlight-card"} ?? null, ['class' => 'select2']) !!}
						</label>
					</div>
				</div>
				
				<div class="grid-x grid-padding-x grid-padding-y">
					<div class="cell auto">
						<label>@icon('b-picture') {{ ucfirst(__('course map')) }}
						{!! Form::select('images[coursemap]', $maps, $arrangement->images->coursemap ?? null, ['class' => 'select2']) !!}
						</label>
					</div>
					<div class="cell auto">
						<label>@icon('b-picture') {{ ucfirst(__('elevation map')) }}
						{!! Form::select('images[elevationmap]', $maps, $arrangement->images->elevationmap ?? null, ['class' => 'select2']) !!}
						</label>
					</div>

				</div>

				<div class="grid-x grid-padding-x grid-padding-y">
					<div class="cell auto">
						<label>@icon('b-picture') {{ ucfirst(__('slides')) }}</label>
						{!! Form::select('slides[]', $slides, $arrangement->slides ?? null, ['class' => 'select2', 'multiple']) !!}
					</div>
				</div>
			</fieldset>

            <div class="fieldset-footer" style="background-color:#eee; margin-top: 0px; border: 1px solid #cacaca; border-top: 0px;">
                <div class="clearfix">
                    <div class="float-right">
                        <button class="button" type="submit" style="margin: 1.1rem;">Save</button>
                    </div>
                </div>
            </div>
		</div>
	</div>

	<div class="grid-x grid-padding-x grid-padding-y" id="content" style="border-bottom: 1px solid #cacaca">
		<div class="cell large-3">
			<h4 class="subheader">@icon('b-initial-letter') Content</h4>
			<p class="lead">Basic information about the trip</p>
		</div>
		<div class="cell large-9">
			<fieldset class="fieldset" style="margin-bottom: 0px;">
				<div class="grid-x grid-padding-x large-up-2">
					<div class="cell">{!! Form::inputWithIcon('text', 'weather', 'weather', false, 'b-cloud') !!}</div>
					<div class="cell">{!! Form::inputWithIcon('text', 'event_memory', 'event memory', false, 'b-medal') !!}</div>
					<div class="cell">
						<div style="padding:1.25rem 0">{!! Form::quill('intro', null, $arrangement->intro ?? null) !!}</div>
					</div>
					<div class="cell">
						<div style="padding:1.25rem 0">{!! Form::quill('description', null, $arrangement->description ?? null) !!}</div>
					</div>
					<div class="cell">
						<div style="padding:1.25rem 0">{!! Form::quill('pasta', null, $arrangement->pasta ?? null) !!}</div>
					</div>
					<div class="cell">
						<div style="padding:1.25rem 0">{!! Form::quill('expo', null, $arrangement->expo ?? null) !!}</div>
					</div>
					<div class="cell">
						<div style="padding:1.25rem 0">{!! Form::quill('course', null, $arrangement->course ?? null) !!}</div>
					</div>
					<div class="cell">
						<div style="padding:1.25rem 0">
							<label for="warming_up">@icon('b-video') Warming up
								<textarea name="warming_up" id="warming_up" cols="30" rows="7">{{ $arrangement->warming_up ?? null }}</textarea>
							</label>
						</div>
					</div>
				</div>
			</fieldset>

            <div class="fieldset-footer" style="background-color:#eee; margin-top: 0px; border: 1px solid #cacaca; border-top: 0px;">
                <div class="clearfix">
                    <div class="float-right">
                        <button class="button" type="submit" style="margin: 1.1rem;">Save</button>
                    </div>
                </div>
            </div>
		</div>
	</div>


	</div>

{!! Form::close() !!}
@endsection

@push('scripts')
<script type="text/javascript">
	var toolbarOpts = [
		[{'header': '1'},{'header': '2'},{'header': ['3', '4', '5', '6', false]}],
		['bold', 'italic', 'underline', 'strike', {'size': 'small'}, {'indent': '+1'}, {'indent': '-1'}],
		['blockquote', 'code-block', {'list':'ordered'}, {'list':'bullet'}],
		['link', 'image', 'video', 'formula'],
		['clean'],

	];

	var options = {
		modules: {
			toolbar: {
				container: toolbarOpts,
                handlers: {
                    image: imageHandler
                }
            }
		},
		placeholder: 'Compose an epic...',
		theme: 'snow'
	};

	var intro_quill = new Quill('#intro_quill', options);
	var description_quill = new Quill('#description_quill', options);
	var pasta_quill = new Quill('#pasta_quill', options);
	var expo_quill = new Quill('#expo_quill', options);
	var course_quill = new Quill('#course_quill', options);
	var including_quill = new Quill('#including_quill', options);
	var excluding_quill = new Quill('#excluding_quill', options);
	var bibs_only_including_quill = new Quill('#bibs_only_including_quill', options);
	var bibs_only_excluding_quill = new Quill('#bibs_only_excluding_quill', options);
	var bibs_only_description_quill = new Quill('#bibs_only_description_quill', options);

	var form = document.querySelector('form');
	form.onsubmit = function() {
		
	  // Populate hidden form on submit
		var intro = document.querySelector('input[name=intro]');
		var description = document.querySelector('input[name=description]');
		var pasta = document.querySelector('input[name=pasta]');
		var expo = document.querySelector('input[name=expo]');
		var course = document.querySelector('input[name=course]');
		var including = document.querySelector('input[name=including]');
		var excluding = document.querySelector('input[name=excluding]');
		var bibs_only_including = document.querySelector('input[name=bibs_only_including]');
		var bibs_only_excluding = document.querySelector('input[name=bibs_only_excluding]');
		var bibs_only_description = document.querySelector('input[name=bibs_only_description]');

		intro.value = intro_quill.root.innerHTML;
		description.value = description_quill.root.innerHTML;
		pasta.value = pasta_quill.root.innerHTML;
		expo.value = expo_quill.root.innerHTML;
		course.value = course_quill.root.innerHTML;
		including.value = including_quill.root.innerHTML;
		excluding.value = excluding_quill.root.innerHTML;
		bibs_only_including.value = bibs_only_including_quill.root.innerHTML;
		bibs_only_excluding.value = bibs_only_excluding_quill.root.innerHTML;
		bibs_only_description.value = bibs_only_description_quill.root.innerHTML;
	};

    function imageHandler() {
        var range = this.quill.getSelection();
        var value = prompt('What is the image URL');
        if(value){
            this.quill.insertEmbed(range.index, 'image', value, Quill.sources.USER);
        }
	}
	
	$('.select2').select2({
		placeholder: "Select an option...",
	});
</script>
@endpush
