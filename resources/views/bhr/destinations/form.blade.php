@extends('bhr.layouts.formview')

@section('breadcrumbs')
@isset ($destination)
{{ Breadcrumbs::render('bhr-destinations-edit', $destination) }}
@else
{{ Breadcrumbs::render('bhr-destinations-create', $wp) }}
@endif
@endsection

@section('title')
@isset ($destination)
{{ ucfirst(__('editing :name', ['name' => $destination->name])) }}
@else
{{ ucfirst(__('creating a destination')) }}
@endif
@endsection

@section('form')
@isset ($destination)
{!! Form::model($destination, ['route' => ['bhr-destinations-update', $wp->uuid, $destination->uuid], 'method' => 'PUT']) !!}
@else
{!! Form::open(['route' => ['bhr-destinations-store', $wp->uuid], 'method' => 'POST']) !!}
@endisset
	<div class="grid-x grid-padding-x">
		<div class="large-9 xlarge-6 cell">
			<fieldset class="fieldset">	

				<div class="grid-x grid-padding-x">
					<div class="large-8 cell">
						{!! Form::zfInput('text', 'name', 'Name', true) !!}
					</div>
					<div class="large-4 cell">
						<h5>{{ ucfirst(__('statuses')) }}</h5>
						{!! Form::zfCheckbox('concept', 'concept') !!}
						{!! Form::zfCheckbox('offline', 'offline') !!}

						{!! Form::label(ucfirst(__('Spotlight'))) !!}
						{!! Form::select('spotlight', [
								null => 'no-spotlight', 
								1 => 'top-left',
								2 => 'top-center', 
								3 => 'top-right',
								4 => 'mid-left',
								5 => 'mid-center', 
								6 => 'mid-right',
								7 => 'bottom-left',
								8 => 'bottom-center', 
								9 => 'bottom-right'
							],$destination->spotlight ?? null) !!}
					</div>
				</div>
				

				<div class="grid-x grid-padding-x">
					<div class="auto cell">
						{!! Form::zfInput('text', 'country', 'Country', true) !!}
					</div>
					<div class="auto cell">
						{!! Form::zfInput('text', 'country_isocode', 'Isocde of the country', true, null, ['maxlength' => 3]) !!}
					</div>
				</div>

				<div class="grid-x grid-padding-y">
					<div class="auto cell">
						{!! Form::quill('description', null, $destination->description ?? null) !!}
					</div>
				</div>

				<div class="small button-group no-gap">
					<a href="{{ url()->previous() }}" class="button clear">{{ __('back') }}</a>
					{!! Form::button(icon('b-save')." ".__('save'), ['type' => 'submit', 'class' => 'button']) !!}
				</div>

			</fieldset>
		</div>
		<div class="large-3 xlarge-6 cell">
			@isset ($destination)
			<fieldset class="fieldset">
				<legend>Images</legend>

				<label>@icon('b-picture') {{ ucfirst(__('header')) }}
				{!! Form::select('images[header]', $headers, $destination->images->header ?? null, ['class' => 'select2']) !!}
				</label>

				<label>@icon('b-picture') {{ ucfirst(__('display')) }}
				{!! Form::select('images[display-card]', $cards, $destination->images->{"display-card"} ?? null, ['class' => 'select2']) !!}
				</label>

				<label>@icon('b-picture') {{ ucfirst(__('display (WILL BE DELETED SOON, USE THE FIRST ONE)')) }}
				{!! Form::select('images[display]', $selection, $destination->images->display ?? null, ['class' => 'select2']) !!}
				</label>
			
			</fieldset>
{{-- 
			<section class="input-section" id="daytoday" data-magellan-target="daytoday">
				<fieldset class="fieldset" id="fields_obj_container">
					<legend>Slides
						<a class="button success tiny" onclick="add_slide_object_fields(0);">@icon('b-plus')</a>
						<a class="button tiny alert" onclick="remove_slide_object_fields();">@icon('b-minus')</a>
					</legend>

					<div class="callout" id="fields_object_0">
						<input type="text" name="slide[]" placeholder="Add a slide">
					</div>
				</fieldset>
			</section>
--}}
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

	function add_slide_object_fields(){
		i = $('[id^="fields_object_"').length;
		if (i == 0){
			$('#fields_obj_container').html('\
						<legend>Slidesr \
							<a class="button success tiny" onclick="add_slide_object_fields(0);">{!! icon('b-plus') !!}</a>\
							<a class="button tiny alert" onclick="remove_slide_object_fields();">{!! icon('b-minus') !!}</a>\
						</legend>\
						<div class="callout" id="fields_object_0">\
							<input type="text" name="slide[]" placeholder="Add a slide">\
						</div>\
			');
		}else{
			previous = i-1;
			$('#fields_object_'+previous).clone(true).attr('id', 'fields_object_'+i).appendTo('#fields_obj_container');
		}
	}

	function remove_slide_object_fields(){
		i = $('[id^="fields_object_"').length;
		previous = i-1;

		if (!(previous >= 1)){
			doNothing();
		}else{

			$('#fields_object_'+previous).remove();
		}
	}

	function doNothing(){
		return false;
	}

	$('.select2').select2({
		placeholder: "Select an option...",
	});
</script>
@endpush