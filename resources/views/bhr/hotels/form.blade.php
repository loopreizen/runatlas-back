@extends('bhr.layouts.formview')

@section('breadcrumbs')
@isset ($hotel)
{{ Breadcrumbs::render('bhr-hotels-edit', $hotel) }}
@else
{{ Breadcrumbs::render('bhr-hotels-create', $d) }}
@endif
@endsection

@section('title')
@isset ($hotel)
{{ ucfirst(__('editing :name', ['name' => $hotel->name])) }}
@else
{{ ucfirst(__('creating a hotel')) }}
@endif
@endsection

@push('style')
	<style type="text/css">
		.quill-editor{
			margin-bottom: 30px;
		}
	</style>
@endpush

@section('form')
@isset ($hotel)
{!! Form::model($hotel, ['route' => ['bhr-hotels-update', $d->uuid, $hotel->uuid], 'method' => 'PUT']) !!}
@else
{!! Form::open(['route' => ['bhr-hotels-store', $d->uuid], 'method' => 'POST']) !!}
@endisset
	<div class="grid-x grid-padding-x">
		<div class="large-9 xlarge-6 cell">
			<fieldset class="fieldset">	

				{!! Form::inputWithIcon('text', 'name', 'Name', true, 'b-building') !!}

				<div class="grid-x grid-padding-y grid-margin-y">
					<div class="cell auto">
						{!! Form::label('bas_supplier', ucfirst(__('bas supplier'))) !!}
						{!! Form::select('bas_supplier', $bas_suppliers, $package->bas_supplier ?? null, ['placeholder' => ucfirst('select a supplier').'...', 'class' => 'select2']) !!}
					</div>
				</div>
				
				<div class="grid-x grid-padding-x">
					<div class="auto cell">
						{!! Form::inputWithIcon('number', 'stars', 'Stars', true, 'b-star', null, ['step' => '0.5', 'min' => '0', 'max' => '5']) !!}
					</div>
					<div class="auto cell">
						<h5>{{ ucfirst(__('statuses')) }}</h5>
						{!! Form::zfCheckbox('offline', 'Offline') !!}
						{!! Form::zfCheckbox('concept', 'Concept') !!}
						{!! Form::zfCheckbox('allotment', 'Allotment') !!}
					</div>
				</div>

				{!! Form::inputWithIcon('text', 'address', 'Address', true, 'b-map-marker') !!}
				
				{!! Form::quill('description', null, $hotel->description ?? null) !!}
{{-- 				{!! Form::quill('including', null, $hotel->including ?? null) !!}
				{!! Form::quill('excluding', null, $hotel->excluding ?? null) !!} --}}

				<div class="small button-group no-gap">
					<a href="{{ url()->previous() }}" class="button clear">{{ __('back') }}</a>
					{!! Form::button('<i class="fa fa-save"></i> '.__('save'), ['type' => 'submit', 'class' => 'button']) !!}
				</div>

				
			</fieldset>
		</div>
		<div class="large-3 xlarge-6 cell">
			@isset ($hotel)
			<fieldset class="fieldset">
				<legend>{{ ucfirst(__('images')) }}</legend>

				<div class="grid-x grid-padding-x  ">
					<div class="auto cell">
						<label>@icon('b-picture') {{ ucfirst(__('front')) }}
						{!! Form::select('images[front]', $squares, $hotel->images->front ?? null, ["class" => "select2"]) !!}
						</label>						
					</div>
					<div class="auto cell">
						<label>@icon('b-picture') {{ ucfirst(__('beds')) }}
						{!! Form::select('images[beds]', $squares, $hotel->images->beds ?? null, ["class" => "select2"]) !!}
						</label>
					</div>
					<div class="auto cell">
						<label>@icon('b-picture') {{ ucfirst(__('other')) }}
						{!! Form::select('images[other]', $squares, $hotel->images->other ?? null, ["class" => "select2"]) !!}
						</label>
					</div>
				</div>
			</fieldset>

			<fieldset class="fieldset">
				<legend>{{ ucfirst(__('files')) }}</legend>
				<p class="subheader">Uploading a new file will open up a new window. after uploading, refresh the page to see the uploaded files</p>
				<div class="clearfix">
					<div class="float-right">
						{{-- <a class="button success round" href="{{ route('bhr-files-create', $hotel->library_uuid) }}" target="_blank"><span class="text white">@icon('b-plus')</span></a> --}}
					</div>
					<div class="float-left">
						{{-- @foreach ($hotel->files as $file)
						<p>
							<a href="{{ route('bhr-files-edit', [$file->library_uuid, $file->uuid]) }}" class="text warning">@icon('b-pencil')</a> <code><strong>{{ strtoupper(get_last("/", $file->mime_type)) }}</strong></code> {{ $file->name }}<br>
							<a href="{{ asset('/storage'.$file->path) }}" target="_blank">/storage{{ $file->path }}</a>
						</p>
						@endforeach --}}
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

	var description_quill = new Quill('#description_quill', options);
	// var including_quill = new Quill('#including_quill', options);
	// var excluding_quill = new Quill('#excluding_quill', options);

	var form = document.querySelector('form');
	form.onsubmit = function() {
		
	  // Populate hidden form on submit
	  var description = document.querySelector('input[name=description]');
	  // var including = document.querySelector('input[name=including]');
	  // var excluding = document.querySelector('input[name=excluding]');

	  description.value = description_quill.root.innerHTML;
	  // including.value = including_quill.root.innerHTML;
	  // excluding.value = excluding_quill.root.innerHTML;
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