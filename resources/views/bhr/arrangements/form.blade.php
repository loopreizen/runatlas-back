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
	<div class="grid-x grid-padding-x">
		<div class="large-6 cell">
			<fieldset class="fieldset">
				<legend>Base info</legend>

				<div class="grid-x grid-padding-x">
					<div class="auto cell"></div>
				</div>

				<div class="grid-x grid-padding-x">
					<div class="small-6 cell">
                        
                        {!! Form::zfInput('text', 'name', 'Name of the event', true) !!}

                        <div class="grid-x grid-padding-x">
                            <div class="cell auto">
                                {!! Form::label('destination_uuid', ucfirst(__('destination'))) !!}
                                {!! Form::select('destination_uuid', $des_selection, $d->uuid ?? "", ['placeholder' => ucfirst(__('select a destination'))."..."]) !!}
                            </div>
                            <div class="cell auto">
                                {!! Form::label('distance_uuid', ucfirst(__('distance'))) !!}
                                {!! Form::select('distance_uuid', $dis_selection, $l->uuid ?? "", ['placeholder' => ucfirst(__('select a distance'))."..."]) !!}
                            </div>
                        </div>

					</div>
					<div class="small-6 cell">
                        <div class="grid-x grid-padding-x">
                            <div class="cell auto">
                                {!! Form::inputWithIcon('number', 'price', 'Price for bib', true, 'b-euro', null, ['step' => '0.01', 'min' => '0']) !!}
                            </div>
                        </div>

						<h6>Status</h6>
						<div class="media-object">
							<div class="media-object-section">{!! Form::zfCheckbox('concept', 'concept') !!}</div>
							<div class="media-object-section">{!! Form::zfCheckbox('offline', 'offline') !!}</div>
							<div class="media-object-section">{!! Form::zfCheckbox('sold_out', 'sold out') !!}</div>
						</div>
						<div class="media-object">
							<div class="media-object-section">{!! Form::zfCheckbox('cancelled', 'cancelled') !!}</div>
							<div class="media-object-section">{!! Form::zfCheckbox('limited', 'limited') !!}</div>
							<div class="media-object-section">{!! Form::zfCheckbox('spotlight', 'spotlight') !!}</div>
						</div>
						
						<div class="media-object">
							<div class="media-object-section">{!! Form::zfCheckbox('allotment', 'allotment') !!}</div>
						</div>

					</div>
				</div>

				<h5 class="type-sidelines soft" style="padding: 1.25rem 0 0 0;"><span>@icon('b-calendar') Date &amp; Time</span></h5>
				<div class="clearfix">
					<div class="float-right">
						{!! Form::zfCheckbox('no_date_known', 'no date known (NOT IN USE YET)') !!}
					</div>
					<div class="float-left">
						<h6 class="subheader">Arrangement range</h6>
					</div>
				</div>
				
				<div class="grid-x grid-padding-x">
					<div class="auto cell">
						{!! Form::inputWithIcon('date', 'departure_date', ucfirst(__('date of departure')), true, 'b-luggage') !!}
					</div>
					<div class="auto cell">
						{!! Form::inputWithIcon('date', 'homecoming_date', ucfirst(__('date of homecoming')), true, 'b-home') !!}
					</div>
				</div>

				<h6 class="subheader">Bookable range</h6>
				<div class="grid-x grid-padding-x">
					<div class="auto cell">
						{!! Form::inputWithIcon('date', 'bookable_from_date', ucfirst(__('from')), true, 'b-calendar') !!}
					</div>
					<div class="auto cell">
						{!! Form::inputWithIcon('date', 'bookable_till_date', ucfirst(__('till')), true, 'b-calendar') !!}
					</div>
				</div>

                <h6 class="subheader">Event dates</h6>
				<div class="grid-x grid-padding-x">
					<div class="auto cell callout">
						{!! Form::inputWithIcon('date', 'event_date', 'Date of the event', true, 'b-calendar') !!}
						{!! Form::inputWithIcon('time', 'event_time', 'Time of the event', true, 'b-clock') !!}
					</div>
					<div class="auto cell callout">
						{!! Form::inputWithIcon('date', 'deadline', 'Booking deadline', true, 'b-calendar') !!}
						{!! Form::inputWithIcon('time', 'time_limit', 'Time limit', true, 'b-clock') !!}
					</div>
				</div>

                <h5 class="type-sidelines soft" style="padding: 1.25rem 0 0 0;"><span>@icon('b-map') {{ ucfirst(__('adresses')) }}</span></h5>

				<div class="grid-x grid-padding-x">
					<div class="auto cell">
						{!! Form::inputWithIcon('text', 'start_address', 'address start location', true, 'b-map-marker', $arrangement->start_adderss ?? null) !!}
					</div>
					<div class="auto cell">
						{!! Form::inputWithIcon('text', 'finish_address', 'address finish location', true, 'b-map-marker', $arrangement->start_adderss ?? null) !!}
					</div>
				</div>

				{!! Form::inputWithIcon('text', 'expo_address', 'address expo', true, 'b-map-marker') !!}

                <h5 class="type-sidelines soft" style="padding: 1.25rem 0 0 0"><span>@icon('b-initial-letter') Text</span></h5>

				<div style="padding: 0 0 1.25rem 0;">{!! Form::quill('including', null, $arrangement->including ?? null) !!}</div>
				<div style="padding: 1.25rem 0;">{!! Form::quill('excluding', null, $arrangement->excluding ?? null) !!}</div>

				{!! Form::inputWithIcon('text', 'weather', 'weather', false, 'b-cloud') !!}
                {!! Form::inputWithIcon('text', 'event_memory', 'event memory', false, 'b-medal') !!}
                
                <div style="padding:1.25rem 0">{!! Form::quill('intro', null, $arrangement->intro ?? null) !!}</div>
                <div style="padding:1.25rem 0">{!! Form::quill('description', null, $arrangement->description ?? null) !!}</div>                
                <div style="padding:1.25rem 0">{!! Form::quill('pasta', null, $arrangement->pasta ?? null) !!}</div>                
                <div style="padding:1.25rem 0">{!! Form::quill('expo', null, $arrangement->expo ?? null) !!}</div>                
                <div style="padding:1.25rem 0 0 0">{!! Form::quill('course', null, $arrangement->course ?? null) !!}</div>                

				<div class="small button-group no-gap" style="margin-top: 35px;">
					<a href="{{ url()->previous() }}" class="button clear">{{ __('back') }}</a>
					{!! Form::button(icon('b-save')." ".__('save'), ['type' => 'submit', 'class' => 'button']) !!}
				</div>
			</fieldset>
			
		</div>
		<div class="large-6 cell">
			@isset ($arrangement)
			<fieldset class="fieldset">
				<legend>Images</legend>
				<div class="float-right">
					<a href="{{ route('bhr-media-home') }}">@icon('b-folder') {{ __('files') }}</a>
				</div>
				<h5>Arrangement images</h5>
				
				<div class="grid-x grid-padding-x grid-padding-y">
					<div class="cell auto">
						<label data-tooltip class="top" data-click-open="false" tabindex="2" title="Explanation of this images still needs to be filled in">@icon('b-picture') {{ ucfirst(__('header')) }}
						{!! Form::select('images[header]', $headers, $arrangement->images->header ?? null, ['class' => 'select2']) !!}
						</label>
					</div>
					<div class="cell auto">
						<label data-tooltip class="top" data-click-open="false" tabindex="2" title="Explanation of this images still needs to be filled in">@icon('b-picture') {{ ucfirst(__('square')) }}
						{!! Form::select('images[square]', $squares, $arrangement->images->square ?? null, ['class' => 'select2']) !!}
						</label>
					</div>
					<div class="cell auto">
						<label data-tooltip class="top" data-click-open="false" tabindex="2" title="Explanation of this images still needs to be filled in">@icon('b-picture') {{ ucfirst(__('card')) }}
						{!! Form::select('images[spotlight-card]', $cards, $arrangement->images->{"spotlight-card"} ?? null, ['class' => 'select2']) !!}
						</label>
					</div>
				</div>
				
				<h5>Information images</h5>

				<div class="grid-x grid-padding-x">
					<div class="cell auto">
						<label data-tooltip class="top" tabindex="2" title="Explanation of this images still needs to be filled in">@icon('b-picture') {{ ucfirst(__('course map')) }}
						{!! Form::select('images[coursemap]', $maps, $arrangement->images->coursemap ?? null, ['class' => 'select2']) !!}
						</label>
					</div>
					<div class="cell auto">
						<label data-tooltip class="top" tabindex="2" title="Explanation of this images still needs to be filled in">@icon('b-picture') {{ ucfirst(__('elevation map')) }}
						{!! Form::select('images[elevationmap]', $maps, $arrangement->images->elevationmap ?? null, ['class' => 'select2']) !!}
						</label>
					</div>

				</div>

				<h5>Slides</h5>
				<div class="grid-x grid-padding-x">
					<div class="cell auto">
						<label data-tooltip class="top" tabindex="2" title="Hello">@icon('b-picture') {{ ucfirst(__('slides')) }}</label>
						{!! Form::select('slides[]', $slides, $arrangement->slides ?? null, ['class' => 'select2', 'multiple']) !!}
					</div>
				</div>
				<br><br>
				<h5>Arrangement images (OLD LOCATIONS)</h5>
				
				<div class="grid-x grid-padding-x grid-padding-y">
					<div class="cell auto">
						<label data-tooltip class="top" data-click-open="false" tabindex="2" title="Explanation of this images still needs to be filled in">@icon('b-picture') {{ ucfirst(__('display')) }}
						{!! Form::select('images[display]', $headers, $arrangement->images->display ?? null, ['class' => 'select2']) !!}
						</label>
					</div>
					<div class="cell auto">
						<label data-tooltip class="top" data-click-open="false" tabindex="2" title="Explanation of this images still needs to be filled in">@icon('b-picture') {{ ucfirst(__('front')) }}
						{!! Form::select('images[front]', $squares, $arrangement->images->front ?? null, ['class' => 'select2']) !!}
						</label>
					</div>
					<div class="cell auto">
						<label data-tooltip class="top" data-click-open="false" tabindex="2" title="Explanation of this images still needs to be filled in">@icon('b-picture') {{ ucfirst(__('card')) }}
							{!! Form::select('images[card]', $cards, $arrangement->images->card ?? null, ['class' => 'select2']) !!}
						</label>
					</div>
				</div>
			</fieldset>
			@endisset			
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

	  intro.value = intro_quill.root.innerHTML;
	  description.value = description_quill.root.innerHTML;
	  pasta.value = pasta_quill.root.innerHTML;
	  expo.value = expo_quill.root.innerHTML;
	  course.value = course_quill.root.innerHTML;
	  including.value = including_quill.root.innerHTML;
	  excluding.value = excluding_quill.root.innerHTML;
	};

    var quill = new Quill('#editor', {
        theme: 'snow',
        modules: {
            toolbar: {
                container: toolbarOpts,
                handlers: {
                    image: imageHandler
                }
            }
        },
    });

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
