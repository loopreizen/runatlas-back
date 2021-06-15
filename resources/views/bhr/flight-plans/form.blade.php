@extends('bhr.layouts.formview')

@section('title')
    @isset($flight_plan)
    {{ ucfirst(__('updating flight plan :code', ['code' => $flight_plan->plan_code])) }}
    @else
    {{ ucfirst(__('creating flight plan')) }}
    @endisset

@endsection

@section('form')
    @isset($flight_plan)
    {!! Form::model($flight_plan, ['route' => ['bhr-flight_plans-update', $flight_plan->id], 'method' => 'PUT']) !!}
    @else
    {!! Form::open(['route' => ['bhr-flight_plans-store'], 'method' => 'POST']) !!}
    @endisset

    <div class="container">
        <div class="grid-x grid-padding-x">
            <div class="cell large-3">
                <h4 class="subheader">Base info</h4>
                <p class="lead">Basic information about the trip</p>
            </div>
            <div class="cell large-9">
                <fieldset class="fieldset" style="margin-bottom: 0px;">
                    <div class="grid-x grid-padding-x">
                        <div class="cell auto">
                            {!! Form::label('bas_supplier', ucfirst(__('bas supplier'))) !!}
                            {!! Form::select('bas_supplier', $bas_suppliers, $flight_plan->bas_supplier ?? null, ['placeholder' => ucfirst('select a supplier').'...', 'class' => 'select2']) !!}

                            <div class="grid-x grid-padding-x grid-padding-y grid-margin-y">
                                <div class="cell auto">
                                    {!! Form::label('start_port', ucfirst(__('start port'))) !!}
                                    {!! Form::select('start_port', $iata_data, $flight_plan->start_port ?? null, ['placeholder' => ucfirst('select a start port').'...', 'class' => 'select2']) !!}
                                </div>
                                <div class="cell auto">
                                    {!! Form::label('flight_type', ucfirst(__('flight type'))) !!}
                                    {!! Form::select('flight_type', ['return' => 'return', 'one-way' => 'one-way'], $flight_plan->flight_type ?? null, ['placeholder' => ucfirst('select a flight type').'...', 'class' => 'select2']) !!}
                                </div>
                            </div>
                            {!! Form::inputWithIcon('text', 'total', 'Total seats', true, 'b-user-family', null) !!}
                            {!! Form::inputWithIcon('datetime-local', 'departure', 'Departure Date', true, 'b-calendar', null) !!}

                        </div>
                        <div class="cell auto">
                            <ul class="no-bullet">
                                <li>{!! Form::zfCheckbox('concept', 'concept') !!}</li>
                                <li>{!! Form::zfCheckbox('tranfser_included', 'Transfer Included') !!}</li>
                                <li>{!! Form::zfCheckbox('transfer_optional', 'Transfer Optional') !!}</li>
                            </ul>
                            {!! Form::quill('extras', null, $flight_plan->extras ?? null) !!}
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

	var extras_quill = new Quill('#extras_quill', options);

	var form = document.querySelector('form');
	form.onsubmit = function() {
		
	  // Populate hidden form on submit
	  var extras = document.querySelector('input[name=extras]');

	  extras.value = extras_quill.root.innerHTML;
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