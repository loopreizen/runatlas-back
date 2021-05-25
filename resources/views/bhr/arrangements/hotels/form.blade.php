@extends('bhr.layouts.formview')

@section('title')
	@isset ($package)
	{{ ucfirst(__('edit hotel in :destination :type on :ddate', ['destination' => $arrangement->destination->name, 'type' => $arrangement->type, 'ddate' => $arrangement->departure_date])) }}
	@else
	{{ ucfirst(__('add an hotel to :destination :type on :ddate', ['destination' => $arrangement->destination->name, 'type' => $arrangement->type, 'ddate' => $arrangement->departure_date])) }}
	@endisset
	
@endsection

@section('breadcrumbs')
	@isset ($package)
		{{ Breadcrumbs::render('bhr-arrangements-hotel-edit', $arrangement) }}
	@else
		{{ Breadcrumbs::render('bhr-arrangements-hotel-add', $arrangement) }}
	@endisset
	
@endsection

@section('form')
<div class="grid-x grid-padding-x">
	<div class="large-6 cell">
		@isset ($package)
		{!! Form::model($package, ['route' => ['bhr-arrangements-hotels-update', $arrangement->webprofile_uuid, $arrangement->uuid, $hotel->uuid], 'method' => 'PUT']) !!}
		@else
		{!! Form::open(['route' => ['bhr-arrangements-hotels-store', $arrangement->webprofile_uuid, $arrangement->uuid], 'method' => 'POST']) !!}
		@endisset
		<fieldset class="fieldset">
			<legend>Hotel selection</legend>
			<div class="grid-x grid-padding-x">
				@isset($package)
				<div class="auto cell">
					hotel
					<h5>{{ $hotel->name }}</h5>
				</div>
				@else
				<div class="auto cell">
					{!! Form::label('hotel_uuid', ucfirst(__('hotel'))) !!}
					{!! Form::select('hotel_uuid', $hotel_selection ?? [], $package->hotel_uuid ?? "", ['placeholder' => ucfirst(__('select an hotel'))."..."]) !!}
				</div>
				@endisset
				<div class="auto cell">
					<h5>{{ ucfirst(__('statuses')) }}</h5>
					{!! Form::zfCheckbox('sold_out', 'Sold Out') !!}
					{!! Form::zfCheckbox('on_request', 'On Request') !!}
				</div>
			</div>

			<div class="grid-x grid-padding-x grid-padding-y">
				<div class="cell auto">
					<h6>Allotment</h6>
					<p>Enter the amount of hotel rooms.</p>
					<div class="input-group">
						<span class="input-group-label">
							<input type="checkbox" name="allotment" class="input-group-label" {{ !(isset($package) && $package->allotment) ?: "checked"  }}>
						</span>
						<input class="input-group-field" type="number" name="allotment_total" id="allotment_total" placeholder="Enter allotment total" value="{{ isset($package) ? $package->allotment_total ?? old('allotment_total') : old('allotment_total') }}">
					</div>
					<p class="help-text" id="allotmentHelpText">The booked amount for this allotment is : {{ isset($package) ? $package->allotment_booked ?? 0 : 0 }}</p>
				</div>
			</div>

			<div class="grid-x grid-padding-x">
				<div class="auto cell">
					{!! Form::inputWithIcon('number', 'price', 'Hotel Package Price', true, 'b-euro', null, ['step' => '0.01', 'min' => '0']) !!}
				</div>
				<div class="auto cell">
					{!! Form::inputWithIcon('number', 'single_room_fee', 'Single room fee', true, 'b-euro', null, ['step' => '0.01', 'min' => '0']) !!}
				</div>
				<div class="auto cell">
					{!! Form::inputWithIcon('number', 'profit', 'Profit over arrangement', true, 'b-euro', null, ['step' => '0.01', 'min' => '0']) !!}
				</div>
			</div>

			{!! Form::quill('description', null, $package->description ?? null) !!}

			<div class="small button-group no-gap">
				<a href="{{ url()->previous() }}" class="button clear">{{ __('back') }}</a>
				{!! Form::button(icon('b-save')." ".__('save'), ['type' => 'submit', 'class' => 'button']) !!}
			</div>

		</fieldset>
		{!! Form::close() !!}
	</div>
</div>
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

	var description_quill = new Quill('#description_quill', options);

	var form = document.querySelector('form');
	form.onsubmit = function() {
		
	  // Populate hidden form on submit
	  var description = document.querySelector('input[name=description]');

	  description.value = description_quill.root.innerHTML;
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