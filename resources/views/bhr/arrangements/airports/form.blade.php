@extends('bhr.layouts.formview')

@section('title')
	@isset ($package)
	{{ ucfirst(__('edit airport in :destination :type on :ddate', ['destination' => $arrangement->destination->name, 'type' => $arrangement->type, 'ddate' => $arrangement->departure_date])) }}
	@else
	{{ ucfirst(__('add an airport to :destination :type on :ddate', ['destination' => $arrangement->destination->name, 'type' => $arrangement->type, 'ddate' => $arrangement->departure_date])) }}
	@endisset
	
@endsection

@section('breadcrumbs')
	@isset ($package)
		{{ Breadcrumbs::render('bhr-arrangements-airport-edit', $arrangement) }}
	@else
		{{ Breadcrumbs::render('bhr-arrangements-airport-add', $arrangement) }}
	@endisset
	
@endsection

@section('form')
<div class="grid-x grid-padding-x">
	<div class="large-6 cell">
		@isset ($package)
		{!! Form::model($package, ['route' => ['bhr-arrangements-airports-update', $arrangement->webprofile_uuid, $arrangement->uuid, $airport->uuid], 'method' => 'PUT']) !!}
		@else
		{!! Form::open(['route' => ['bhr-arrangements-airports-store', $arrangement->webprofile_uuid, $arrangement->uuid], 'method' => 'POST']) !!}
		@endisset
		<fieldset class="fieldset">
			<legend>airport selection</legend>
			<div class="grid-x grid-padding-x">
				@isset($package)
				<div class="auto cell">
					airport
					<h5>{{ $airport->name }}</h5>
				</div>
				@else
				<div class="auto cell">
					{!! Form::label('airport_uuid', ucfirst(__('airport'))) !!}
					{!! Form::select('airport_uuid', $airport_selection, $package->airport_uuid ?? "", ['placeholder' => ucfirst(__('select an airport'))."..."]) !!}
				</div>
				@endisset
				<div class="auto cell">
					{!! Form::zfInput('text', 'organizer', 'Organizer', true, null) !!}
				</div>
			</div>

			<div class="grid-x grid-padding-y grid-margin-y" style="padding-bottom: 30px;">
				<div class="cell auto">
					{!! Form::label('bas_supplier', ucfirst(__('bas supplier'))) !!}
					{!! Form::select('bas_supplier', $bas_suppliers, $package->bas_supplier_code ?? null, ['placeholder' => ucfirst('select a supplier').'...', 'class' => 'select2']) !!}
				</div>
			</div>

			<div class="grid-x grid-padding-x">
				<div class="auto cell">
					{!! Form::inputWithIcon('number', 'price', 'Airport Package Price', true, 'b-euro', null, ['step' => '0.01', 'min' => '0']) !!}
				</div>
				<div class="auto cell">
					<h5>{{ ucfirst(__('statuses')) }}</h5>
					{!! Form::zfCheckbox('offline', 'offline') !!}
					{!! Form::zfCheckbox('concept', 'concept') !!}
					{!! Form::zfCheckbox('sold_out', 'sold out') !!}
				</div>
			</div>

			<div class="grid-x grid-padding-x">
				<div class="auto cell">
					{!! Form::inputWithIcon('number', 'transfer_price', 'package transfer price', false, 'b-euro', null, ['step' => '0.01', 'min' => '0']) !!}
				</div>
				<div class="auto cell">
					<h5>{{ ucfirst(__('transfer')) }}</h5>
					{!! Form::zfCheckbox('transfer_included', 'included') !!}
					{!! Form::zfCheckbox('transfer_optional', 'optional') !!}
				</div>
			</div>

			<div class="grid-x grid-padding-x grid-padding-y">
				<div class="cell auto">
					<h6>Allotment</h6>
					<p>Enter the amount of seats.</p>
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
					<h5 class="type-sidelines soft" style="margin-top: 50px;"><span>{{ ucfirst(__('schedule')) }}</span></h5>
					
					<div class="grid-x grid-padding-x">
						<div class="auto cell">
							{!! Form::inputWithIcon('text', 'base_haven', 'Base Airport', true, 'b-airplane') !!}
						</div>
						<div class="auto cell">
							{!! Form::inputWithIcon('text', 'foreign_haven', 'Foreign Airport', true, 'b-airplane') !!}
						</div>
					</div>
				</div>
			</div>
			<div class="grid-x grid-padding-x small-up-1">
				<div class="cell">
					<h6>Departure</h6>
					<div class="grid-x grid-padding-x">
						<div class="cell auto large-6">
							{{ Form::inputWithIcon('text', 'departure_flight_number', 'Departure Flight number', true, 'b-airplane') }}
						</div>
					</div>
					<div class="grid-x grid-padding-x">
						<div class="auto cell">
							{!! Form::inputWithIcon('datetime-local', 'departure_from_date', 'Departure From (dd-mm-yyyy uu:mm localtime)', true, 'b-calendar') !!}
						</div>
						<div class="auto cell">
							{!! Form::inputWithIcon('datetime-local', 'departure_till_date', 'Departure till (dd-mm-yyyy uu:mm localtime)', true, 'b-calendar') !!}
						</div>
					</div>
				</div>
				<div class="cell">
					<h6>Homecoming</h6>
					<div class="grid-x grid-padding-x">
						<div class="cell auto large-6">
							{{ Form::inputWithIcon('text', 'homecoming_flight_number', 'Homecoming Flight number', true, 'b-airplane') }}
						</div>
					</div>
					<div class="grid-x grid-padding-x">
						<div class="auto cell">
							{!! Form::inputWithIcon('datetime-local', 'homecoming_from_date', 'Homecoming From (dd-mm-yyyy uu:mm localtime)', true, 'b-calendar') !!}
						</div>
						<div class="auto cell">
							{!! Form::inputWithIcon('datetime-local', 'homecoming_till_date', 'Homecoming till (dd-mm-yyyy uu:mm localtime)', true, 'b-calendar') !!}
						</div>
					</div>
				</div>
			</div>

			<div class="grid-x grid-padding-y">
				<div class="auto cell">
					{!! Form::quill('description', null, $package->description ?? null) !!}
				</div>
			</div>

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