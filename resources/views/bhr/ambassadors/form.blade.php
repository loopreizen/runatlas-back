@extends('bhr.layouts.formview')

@section('breadcrumbs')
@isset ($ambassador)
	{{ Breadcrumbs::render('bhr-ambassadors-edit', $ambassador) }}
	@else
	{{ Breadcrumbs::render('bhr-ambassadors-create', $wp) }}
@endisset
@endsection

@section('title')
@isset ($ambassador)
	{{ ucfirst(__('editing :name', ['name' => $ambassador->name])) }}
	@else
	{{ ucfirst(__('add a ambassador')) }}
@endisset
@endsection

@section('form')
@isset ($ambassador)
{!! Form::model($ambassador, ['route' => ['bhr-ambassadors-update', $wp->uuid, $ambassador->uuid], 'method' => 'PUT']) !!}
@else
{!! Form::open(['route' => ['bhr-ambassadors-store', $wp->uuid], 'method' => 'POST']) !!}
@endisset
	<div class="grid-x grid-padding-x">
		<div class="large-6 cell">
			<fieldset class="fieldset">
				<legend>Info</legend>

				<div class="grid-x grid-padding-x">
					<div class="auto cell">
						{!! Form::zfInput('text', 'first_name', 'first name', true, null) !!}
					</div>
					<div class="auto cell">
						{!! Form::zfInput('text', 'last_name', 'last name', true, null) !!}
					</div>
					<div class="auto cell">
						<h5>Statuses</h5>
						{!! Form::zfCheckbox('offline', 'offline') !!}
						{!! Form::zfCheckbox('concept', 'concept') !!}
					</div>
				</div>

				{!! Form::quill('bio', null, $ambassador->bio ?? null) !!}
				{!! Form::quill('page_content', null, $ambassador->page_content ?? null) !!}

				<div class="grid-x grid-padding-y">
					<div class="auto cell">
						<h5>{{ ucfirst(__('socials')) }}</h5>
						{!! Form::inputWithIcon('text', 'socials[instagram]', 'instagram', false, 'ra-instagram') !!}
						{!! Form::inputWithIcon('text', 'socials[facebook]', 'facebook', false, 'ra-facebook') !!}
						{!! Form::inputWithIcon('text', 'socials[twitter]', 'twitter', false, 'ra-twitter') !!}
						{!! Form::inputWithIcon('text', 'socials[youtube]', 'youtube', false, 'ra-youtube') !!}
						{!! Form::inputWithIcon('text', 'socials[linkedin]', 'linkedin', false, 'ra-linkedin') !!}
					</div>
				</div>

				<div class="grid-x grid-padding-x grid-padding-y ">
					<div class="auto cell">
						<button type="submit" class="button">@icon('b-save') save</button>
					</div>
				</div>
			</fieldset>
		</div>
		@isset ($ambassador)
	    <div class="large-6 cell">
	    	<fieldset class="fieldset">
	    		<legend>Files</legend>
	    		<div class="grid-x grid-padding-x">
	    			<div class="auto cell">
						<label>@icon('b-picture') {{ ucfirst(__('header')) }}
						{!! Form::select('images[header]', $selection ?? '', $ambassador->images->header ?? null) !!}
						</label>
						<button type="submit" class="button">save</button>
	    			</div>
	    			<div class="auto cell">
						<label>@icon('b-picture') {{ ucfirst(__('headshot')) }}
						{!! Form::select('images[headshot]', $selection ?? '', $ambassador->images->headshot ?? null) !!}
						</label>
	    			</div>
	    			<div class="auto cell">
	    				<div class="float-right">
	    				<a href="{{ route('bhr-files-create', [$ambassador->library_uuid, 'ref='.urlencode(url()->current()) ]) }}" class="button success clear">@icon('b-plus') upload</a>
	    				</div>
	    			</div>
	    		</div>
	    		<div class="grid-x grid-padding-x">
	    			<div class="auto cell">
	    				<div class="callout">
	    					<em>Uploaded files {{ $ambassador->fullname }}</em>
							@foreach ($ambassador->files as $file)
							<div class="media-object">
								<div class="media-object-section">
									<img src="{{ asset('storage/'.$file->path) }}" style="max-width: 100px; max-height: 100px;">
								</div>
								<div class="media-object-section">
									<strong>{{ $file->name }}</strong><br>
									{{ config('app.url') }}storage{{ $file->path }}<br>

								</div>
							</div>
							@endforeach
						</div>
	    			</div>
	    		</div>
	    	</fieldset>
	    </div>
		@endisset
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

	var bio_quill = new Quill('#bio_quill', options);
	var page_content_quill = new Quill('#page_content_quill', options);

	var form = document.querySelector('form');
	form.onsubmit = function() {
		
	  // Populate hidden form on submit
	  var bio = document.querySelector('input[name=bio]');
	  var page_content = document.querySelector('input[name=page_content]');

	  bio.value = bio_quill.root.innerHTML;
	  page_content.value = page_content_quill.root.innerHTML;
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