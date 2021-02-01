@extends('bhr.layouts.formview')

@section('breadcrumbs')
    @isset($page)
        {{ Breadcrumbs::render('bhr-pages-edit', $page) }}
    @else
        {{ Breadcrumbs::render('bhr-pages-create', $wp) }}
    @endisset
@endsection

@section('title')
    @isset($page)
        {{ ucfirst(__('editing :name', ['name' => $page->name])) }}
    @else
        {{ ucfirst(__('create a page')) }}
    @endisset
@endsection

@section('form')
    <div class="grid-x grid-padding-x">
        <div class="auto cell">
            <fieldset class="fieldset">
                @isset($page)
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
                        null => ucfirst(__('choose the page type')) . '...',
                        'about' => ucfirst(__('about')),
                        'content' => ucfirst(__('content')),
                        'legal' => ucfirst(__('legal')),
                        'service' => ucfirst(__('service')),
                        'miscellaneous' => ucfirst(__('miscellaneous')),
                        ]) !!}
                    </div>
                </div>

                <div class="grid-x grid-padding-x grid-padding-y">
					<div class="cell auto">
						<label>@icon('b-picture') {{ ucfirst(__('headers')) }}</label>
						{!! Form::select('header[]', $headers, $page->header ?? null, ['class' => 'select2', 'multiple']) !!}
					</div>
				</div>

                <textarea name="content" id="editor">
                    {!! $page->content ?? old('content') !!}
                </textarea>

                <div class="grid-x grid-padding-y">
                    <div class="auto cell">
                        <button type="submit" class="button" for="ckeditor">@icon('b-save') Save</button>
                    </div>
                </div>

            </fieldset>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('ckeditor/ckeditor.js') }}"></script>
    <script type="text/javascript">
        $('.select2').select2({
            placeholder: "Select an option...",
        });
    </script>
    <script>
        ClassicEditor
            .create(document.querySelector('#editor'), {
                fontColor: {
                    colors: [{
                            color: 'hsl(197, 100%, 47%)',
                            label: 'Loopreizen Blauw'
                        },
                        {
                            color: 'hsl(0, 0%, 100%)',
                            label: 'White',
                            hasBorder: true
                        },
                    ]
                },

                toolbar: {
                    items: [
                        'heading',
                        '|',
                        'bold',
                        'italic',
                        'link',
                        'bulletedList',
                        'numberedList',
                        '|',
                        'indent',
                        'outdent',
                        '|',
                        'blockQuote',
                        'insertTable',
                        'mediaEmbed',
                        'undo',
                        'redo',
                        'fontSize',
                        'horizontalLine',
                        'fontColor',
                        'imageInsert'
                    ]
                },
                language: 'nl',
                image: {
                    // You need to configure the image toolbar, too, so it shows the new style
                    // buttons as well as the resize buttons.
                    toolbar: [
                        'imageStyle:alignLeft', 'imageStyle:alignCenter', 'imageStyle:alignRight',
                        '|',
                        'imageResize',
                        '|',
                        'imageTextAlternative'
                    ],

                    // Configure the available styles.
                    styles: [
                        'alignLeft', 'alignCenter', 'alignRight'
                    ],

                    // Configure the available image resize options.
                    resizeOptions: [{
                            name: 'imageResize:original',
                            label: 'Original',
                            value: null
                        },
                        {
                            name: 'imageResize:50',
                            label: '50%',
                            value: '50'
                        },
                        {
                            name: 'imageResize:75',
                            label: '75%',
                            value: '75'
                        }
                    ],
                },
                table: {
                    contentToolbar: [
                        'tableColumn',
                        'tableRow',
                        'mergeTableCells'
                    ]
                },
                licenseKey: '',

            })
            .then(editor => {
                window.editor = editor;
            })
            .catch(error => {
                console.error('Oops, something went wrong!');
                console.error(
                    'Please, report the following error on https://github.com/ckeditor/ckeditor5/issues with the build id and the error stack trace:'
                );
                console.warn('Build id: gs01n4yn3tft-pc9lz74yf79v');
                console.error(error);
            });

    </script>
    <script type="text/javascript">
        var toolbarOpts = [
            [{
                'header': '1'
            }, {
                'header': '2'
            }, {
                'header': ['3', '4', '5', '6', false]
            }],
            ['bold', 'italic', 'underline', 'strike', {
                'size': 'small'
            }, {
                'indent': '+1'
            }, {
                'indent': '-1'
            }],
            ['blockquote', 'code-block', {
                'list': 'ordered'
            }, {
                'list': 'bullet'
            }],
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
            if (value) {
                this.quill.insertEmbed(range.index, 'image', value, Quill.sources.USER);
            }
        }

    </script>
@endpush
