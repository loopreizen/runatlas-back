@extends('bhr.layouts.formview')

@section('title')
    {{ ucfirst(__('new event for :profile', ['profile' => $wp->name ?? "Nameless"])) }}
@endsection

@section('form')

@isset($event)
{!! Form::model($event, ['route' => ['bhr-events-update', $wp->uuid, $event->id], 'method' => 'PUT']) !!}
@else
{!! Form::open(['route' => ['bhr-events-store', $wp->uuid], 'method' => 'POST']) !!}
@endisset

    <div class="grid-x grid-padding-x grid-padding-y" id="core-information" style="border-bottom: 1px solid #cacaca">
        <div class="cell large-3">
            <h4 class="subheader">Base info</h4>
            <p class="lead">Basic information about the event</p>
        </div>
        <div class="cell large-9">
            <fieldset class="fieldset" style="margin-bottom: 0px;">
                <div class="grid-x grid-padding-x">
                    <div class="cell large-8">
                        {!! Form::zfInput('text', 'name', 'Name of the event', true) !!}

						<div class="grid-x grid-padding-x grid-padding-y">
							<div class="cell auto">
								{!! Form::inputWithIcon('date', 'due_date', 'event date', true, 'b-calendar', $event->due_date ?? null) !!}
							</div>
							<div class="cell auto">
								{!! Form::inputWithIcon('time', 'start_time', 'start time', true, 'b-clock', $event->start_time ?? null, ['step' => '0']) !!}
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
									<li>{!! Form::zfCheckbox('sold_out', 'sold out') !!}</li>
									<li>{!! Form::zfCheckbox('on_request', 'on request') !!}</li>
								</ul>
							</div>
							<div class="cell auto">
								<ul class="menu vertical">
									<li>{!! Form::zfCheckbox('spotlight', 'spotlight') !!}</li>
									<li>{!! Form::zfCheckbox('airtrade_api_active', 'Airtrade API active?') !!}</li>
									<li>{!! Form::zfCheckbox('pre_sign_up', 'Pre Sign up') !!}</li>
								</ul>
							</div>
						</div>
                    </div>

                    <div class="cell large-4">
                        <div class="grid-y" style="height: 150px;">
                            <div class="cell auto">
                                {!! Form::label('destination_uuid', ucfirst(__('destination'))) !!}
                                {!! Form::select('destination_uuid', $des_selection, $d->uuid ?? "", ['placeholder' => ucfirst(__('select a destination')).'...', 'class' => 'select2']) !!}
                            </div>
							<div class="cell auto">
								{!! Form::label('bas_supplier_code', ucfirst(__('bas supplier'))) !!}
								{!! Form::select('bas_supplier_code', $bas_suppliers, $arrangement->bas_supplier_code ?? null, ['placeholder' => ucfirst('select a supplier').'...', 'class' => 'select2']) !!}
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
						{!! Form::inputWithIcon('text', 'start_address', 'address start location', true, 'b-map-marker', $event->start_address ?? null) !!}
					</div>
					<div class="auto cell">
						{!! Form::inputWithIcon('text', 'finish_address', 'address finish location', true, 'b-map-marker', $event->finish_address ?? null) !!}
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
						{!! Form::select('image_header', $headers, $event->image_header ?? null, ['class' => 'select2']) !!}
						</label>
					</div>
					<div class="cell auto">
						<label>@icon('b-picture') {{ ucfirst(__('square')) }}
						{!! Form::select('image_square', $squares, $event->image_square ?? null, ['class' => 'select2']) !!}
						</label>
					</div>
					<div class="cell auto">
						<label>@icon('b-picture') {{ ucfirst(__('card')) }}
						{!! Form::select('image_spotlight', $cards, $event->image_spotlight ?? null, ['class' => 'select2']) !!}
						</label>
					</div>
				</div>
				
				<div class="grid-x grid-padding-x grid-padding-y">
					<div class="cell auto">
						<label>@icon('b-picture') {{ ucfirst(__('course map')) }}
						{!! Form::select('image_coursemap', $maps, $event->image_coursemap ?? null, ['class' => 'select2']) !!}
						</label>
					</div>
					<div class="cell auto">
						<label>@icon('b-picture') {{ ucfirst(__('elevation map')) }}
						{!! Form::select('image_elevationmap', $maps, $event->image_elevationmap ?? null, ['class' => 'select2']) !!}
						</label>
					</div>
				</div>

				<div class="grid-x grid-padding-x grid-padding-y">
					<div class="cell auto">
						<label>@icon('b-picture') {{ ucfirst(__('slides')) }}</label>
						{!! Form::select('slides[]', $slides, $event->slides ?? null, ['class' => 'select2', 'multiple']) !!}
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
						<div style="padding:1.25rem 0">{!! Form::quill('description', null, $event->description ?? null) !!}</div>
					</div>
					<div class="cell">
						<div style="padding:1.25rem 0">{!! Form::quill('pasta', null, $event->pasta ?? null) !!}</div>
					</div>
					<div class="cell">
						<div style="padding:1.25rem 0">{!! Form::quill('expo', null, $event->expo ?? null) !!}</div>
					</div>
					<div class="cell">
						<div style="padding:1.25rem 0">{!! Form::quill('course', null, $event->course ?? null) !!}</div>
					</div>
					<div class="cell">
						<div style="padding:1.25rem 0">
							<label for="warming_up">@icon('b-video') Warming up
								<textarea name="warming_up" id="warming_up" cols="30" rows="7">{{ $event->warming_up ?? null }}</textarea>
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
        var pasta_quill = new Quill('#pasta_quill', options);
        var expo_quill = new Quill('#expo_quill', options);
        var course_quill = new Quill('#course_quill', options);
        var including_quill = new Quill('#including_quill', options);
        var excluding_quill = new Quill('#excluding_quill', options);

        var form = document.querySelector('form');
        form.onsubmit = function() {
            
            // Populate hidden form on submit
            var description = document.querySelector('input[name=description]');
            var pasta = document.querySelector('input[name=pasta]');
            var expo = document.querySelector('input[name=expo]');
            var course = document.querySelector('input[name=course]');
            var including = document.querySelector('input[name=including]');
            var excluding = document.querySelector('input[name=excluding]');

            description.value = description_quill.root.innerHTML;
            pasta.value = pasta_quill.root.innerHTML;
            expo.value = expo_quill.root.innerHTML;
            course.value = course_quill.root.innerHTML;
            including.value = including_quill.root.innerHTML;
            excluding.value = excluding_quill.root.innerHTML;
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