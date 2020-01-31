@extends('bhr.layouts.formview')

@section('breadcrumbs')
@isset ($page)
	{{ Breadcrumbs::render('bhr-pages-edit', $page) }}
	@else
	{{ Breadcrumbs::render('bhr-pages-create', $wp) }}
@endisset
@endsection

@section('title')
@isset ($page)
	{{ ucfirst(__('editing :name', ['name' => $page->name])) }}
	@else
	{{ ucfirst(__('create a page')) }}
@endisset
@endsection

@section('form')
	<div class="grid-x grid-padding-x">
		<div class="auto cell">
			<fieldset class="fieldset">
				@isset ($page)
				{!! Form::model($page, ['route' => ['bhr-pages-update', $wp->uuid, $page->id], 'method' => 'PUT']) !!}
				@else
				{!! Form::open(['route' => ['bhr-pages-store', $wp->uuid], 'method' => 'POST']) !!}
				@endisset

				<div class="grid-x grid-padding-x">
					<div class="auto cell">
						{!! Form::zfInput('text', 'name', 'name', true, null) !!}
					</div>
					<div class="shrink cell">
						<h5>Statuses</h5>
						{!! Form::zfCheckbox('offline', 'Offline') !!}
						{!! Form::zfCheckbox('concept', 'Concept') !!}
					</div>
					<div class="auto cell">
						{!! Form::label('type', ucfirst(__('type'))) !!}
						{!! Form::select('type', [
							null => ucfirst(__('choose the page type')).'...', 
							'about' => ucfirst(__('about')),
							'content' => ucfirst(__('content')),
							'legal' => ucfirst(__('legal')), 
							'service' => ucfirst(__('service')), 
							'miscellaneous' => ucfirst(__('miscellaneous')),
						]) !!}
					</div>
				</div>
				

				{!! Form::quill('content', null, $page->content ?? null) !!}

				<div class="grid-x grid-padding-y">
					<div class="auto cell">
						<button type="submit" class="button">@icon('b-save') Save</button>
					</div>
				</div>
				
			</fieldset>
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

		var content_quill = new Quill('#content_quill', options);

		var form = document.querySelector('form');
		form.onsubmit = function() {
			
		  // Populate hidden form on submit
		  var content = document.querySelector('input[name=content]');

		  content.value = content_quill.root.innerHTML;
		};

	    function imageHandler() {
	        var range = this.quill.getSelection();
	        var value = prompt('What is the image URL');
	        if(value){
	            this.quill.insertEmbed(range.index, 'image', value, Quill.sources.USER);
	        }
	    }
	</script>
@endpush