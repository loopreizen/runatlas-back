@extends('bhr.layouts.formview')

@section('breadcrumbs')
	@isset ($package)
		{{ Breadcrumbs::render('bhr-arrangements-distances-edit', $arrangement) }}
	@else
		{{ Breadcrumbs::render('bhr-arrangements-distances-add', $arrangement) }}
	@endisset
	
@endsection

@section('title')
	@isset ($package)
	{{ ucfirst(__('edit distance in :destination on :ddate', ['destination' => $arrangement->destination->name, 'ddate' => $arrangement->departure_date])) }}
	@else
	{{ ucfirst(__('add an distance to :destination on :ddate', ['destination' => $arrangement->destination->name, 'ddate' => $arrangement->departure_date])) }}
	@endisset
@endsection

@section('form')
	@isset ($package)
	<a class="button" style="margin-bottom: 0px;" href="{{ route('bhr-arrangements-distances-images', [$arrangement->webprofile_uuid, $arrangement->uuid, $distance->uuid]) }}">@icon('b-picture') images</a>
	{!! Form::model($package, ['route' => ['bhr-arrangements-distances-update', $arrangement->webprofile_uuid, $arrangement->uuid, $distance->uuid], 'method' => 'PUT']) !!}
	@else
	{!! Form::open(['route' => ['bhr-arrangements-distances-store', $arrangement->webprofile_uuid, $arrangement->uuid], 'method' => 'POST']) !!}
	@endisset
	<div class="grid-x grid-padding-x">
		<div class="large-6 cell">
			<fieldset class="fieldset">
				<legend>Distance selection</legend>

				<div class="grid-x grid-padding-x">
					<div class="auto cell">
						@isset($package)
						<h6>{{ $distance->name }} {{ $distance->length }}</h6>
						{!! Form::zfInput('text', 'name', 'Name of the event', true) !!}
						@else
						{!! Form::zfInput('text', 'name', 'Name of the event', true) !!}
						{!! Form::select('distance_uuid', $distance_selection, $package->distance_uuid ?? "", ['placeholder' => ucfirst(__('select an distance'))."..."]) !!}
						@endisset
					</div>
					<div class="auto cell">
						<h5>{{ ucfirst(__('statuses')) }}</h5>
						{!! Form::zfCheckbox('offline', 'Offline') !!}
						{!! Form::zfCheckbox('concept', 'Concept') !!}
						{!! Form::zfCheckbox('sold_out', 'Sold Out') !!} <br>
						{!! Form::zfCheckbox('allotment', 'Allotment') !!}
						{!! Form::zfCheckbox('spotlight', 'Spotlight') !!}
					</div>
				</div>

				<div class="grid-x grid-padding-x">
					<div class="auto cell">
						{!! Form::inputWithIcon('number', 'price', 'Price for bib', true, 'b-euro', null, ['step' => '0.01', 'min' => '0']) !!}
					</div>
					<div class="auto cell">
						{!! Form::inputWithIcon('date', 'event_date', 'Date of the event', true, 'b-calendar') !!}
						{!! Form::inputWithIcon('time', 'event_time', 'Time of the event', true, 'b-clock') !!}
					</div>
					<div class="auto cell">
						{!! Form::inputWithIcon('date', 'deadline', 'Booking deadline', true, 'b-calendar') !!}
						{!! Form::inputWithIcon('time', 'time_limit', 'Time limit', true, 'b-clock') !!}
					</div>
				</div>

				<div class="grid-x grid-padding-x">
					<div class="auto cell">
						{!! Form::inputWithIcon('text', 'start_address', 'address start location', true, 'b-map-marker', $package->start_adderss ?? null) !!}
					</div>
					<div class="auto cell">
						{!! Form::inputWithIcon('text', 'finish_address', 'address finish location', true, 'b-map-marker', $package->start_adderss ?? null) !!}
					</div>
				</div>
				
				{!! Form::inputWithIcon('text', 'expo_address', 'address expo', true, 'b-map-marker') !!}

				{!! Form::quill('including', null, $package->including ?? null) !!}
				{!! Form::quill('excluding', null, $package->excluding ?? null) !!}

				<div class="small button-group no-gap" style="margin-top: 35px;">
					<a href="{{ url()->previous() }}" class="button clear">{{ __('back') }}</a>
					{!! Form::button(icon('b-save')." ".__('save'), ['type' => 'submit', 'class' => 'button']) !!}
				</div>
			</fieldset>
		</div>
		<div class="large-6 cell">
			<fieldset class="fieldset">
				<legend>Texts</legend>
				{!! Form::inputWithIcon('text', 'weather', 'weather', false, 'b-cloud') !!}
				{!! Form::inputWithIcon('text', 'event_memory', 'event memory', false, 'b-medal') !!}

				{!! Form::quill('intro', null, $package->intro ?? null) !!}
				{!! Form::quill('description', null, $package->description ?? null) !!}
				{!! Form::quill('pasta', null, $package->pasta ?? null) !!}
				{!! Form::quill('expo', null, $package->expo ?? null) !!}
				{!! Form::quill('course', null, $package->course ?? null) !!}
			</fieldset>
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
                container: toolbarOptions,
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
</script>
@endpush