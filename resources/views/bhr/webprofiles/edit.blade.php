@extends('bhr.layouts.formview')

@section('breadcrumbs')
    {{ Breadcrumbs::render('bhr-webprofiles-edit', $wp) }}
@endsection

@section('title')
    {{ ucfirst(__('editing :name', ['name' => $wp->name])) }}
@endsection

@section('form')
<form action="{{ route('bhr-webprofiles-update', [$wp->uuid]) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method("PUT")

    <div class="grid-x grid-padding-x">
        <div class="large-9 xlarge-6 cell">
            <fieldset class="fieldset">
                <h4>{{ $wp->name }} - {{ $wp->code }}</h4>
                <div class="grid-x grid-padding-x large-up-3">
                    <div class="cell">
                        <label for="locale">
                            Locale <span class="text alert">@icon('b-star-of-life')</span>
                            <input id="locale" name="locale" type="text" value="{{ $wp->locale }}" required>
                        </label>
                    </div>
                    <div class="cell">
                        <label for="locale">
                            Profile type <span class="text alert">@icon('b-star-of-life')</span>
                            <select id="type" name="type">
                                <option value="full_domain">{{ __('full domain') }}</option>
                                <option value="sub_domain">{{ __('sub domain') }}</option>
                            </select>
                        </label>
                    </div>
                    <div class="cell">
                    </div>
                </div>

                <div class="grid-x grid-padding-x">
                    <div class="cell auto">
                        <label for="url"> URL
                            <input type="text" name="url" id="url" value="{{ $wp->url }}">
                        </label>
                    </div>
                </div>
                    
                <h5 class="type-sidelines soft" style="padding: 1.25rem 0 0 0;"><span>Header</span></h5>
                <div id="header-input-container">
                    <fieldset class="header-input-group" id="header_button_0">
                        <div class="grid-x grid-padding-x">
                            <div class="cell shrink">
                                <label for="header[0][text]"> Text
                                    <input type="text" name="header[0][text]" id="header[0][text]" placeholder="Text of the button">
                                </label>
                            </div>
                            <div class="cell auto">
                                <label for="header[0][uri]"> URI
                                    <input type="text" name="header[0][uri]" id="header[0][uri]" placeholder="Where does the link take you?">
                                </label>
                            </div>
                        </div>
                    </fieldset>
                </div>
                <a id="add-header-inputs" onClick="add_navigation_inputs('header')" class="text success">+ Add field</a>

                <h5 class="type-sidelines soft" style="padding: 1.25rem 0 0 0;"><span>Footer Sitemap</span></h5>
                <div id="footer-input-container">
                    <fieldset class="footer-input-group" id="footer_button_0">
                        <div class="grid-x grid-padding-x">
                            <div class="cell shrink">
                                <label for="footer[0][text]"> Text
                                    <input type="text" name="footer[0][text]" id="footer[0][text]" placeholder="Text of the button">
                                </label>
                            </div>
                            <div class="cell auto">
                                <label for="footer[0][uri]"> URI
                                    <input type="text" name="footer[0][uri]" id="footer[0][uri]" placeholder="Where does the link take you?">
                                </label>
                            </div>
                        </div>
                    </fieldset>
                </div>
                <a id="add-footer-inputs" onClick="add_navigation_inputs('footer')" class="text success">+ Add field</a>
            </fieldset>
        </div>

        <div class="cell large-9 xlarge-6">
            <fieldset class="fieldset">
                <div class="grid-x grid-padding-x">
                    <div class="cell auto">
                        <label for="logo"> Logo
                            <input type="file" name="logo" id="logo">
                            <img src="http://placehold.it/600X200?text=logo" alt="">
                        </label>
                    </div>
                </div>

                <h5 class="type-sidelines soft" style="padding: 1.25rem 0 0 0;"><span>Social media</span></h5>
                <div id="footer-input-container">
                    <fieldset class="footer-input-group" id="footer_button_0">
                        <div class="grid-x grid-padding-x">
                            <div class="cell shrink">
                                <label for="footer[0][text]"> Text
                                    <input type="text" name="footer[0][text]" id="footer[0][text]" placeholder="Text of the button">
                                </label>
                            </div>
                            <div class="cell auto">
                                <label for="footer[0][uri]"> URI
                                    <input type="text" name="footer[0][uri]" id="footer[0][uri]" placeholder="Where does the link take you?">
                                </label>
                            </div>
                        </div>
                    </fieldset>
                </div>
                <a id="add-footer-inputs" onClick="add_navigation_inputs('footer')" class="text success">+ Add field</a>
            </fieldset>
        </div>

    </div>

    <button class="button" type="submit">Save</button>
</form>
@endsection

@push('scripts')
    <script type="text/javascript">
    function add_navigation_inputs(loc){
        id = makeid(5);

        var html = '';
        html += '<fieldset class="'+loc+'-input-group" id="'+loc+'_button_'+id+'">';
        html += '<div class="grid-x grid-padding-x">';
        html += '<div class="cell shrink">';
        html += '<label for="'+loc+'['+id+'][text]"> Text';
        html += '<input type="text" name="'+loc+'['+id+'][text]" id="'+loc+'['+id+'][text]" placeholder="Text of the button">';
        html += '</label>';
        html += '</div>';
        html += '<div class="cell auto">';
        html += '<label for="'+loc+'['+id+'][uri]"> URI';
        html += '<input type="text" name="'+loc+'['+id+'][uri]" id="'+loc+'['+id+'][uri]" placeholder="Where does the link take you?">';
        html += '</label>';
        html += '</div>';
        html += '<div class="cell shrink" style="margin-top: 1.5rem;">';
        html += '<a id="remove-input-'+id+'" class="button alert" onClick="remove_navigation_inputs(\''+id+'\', \''+loc+'\')">@icon("b-bin")</a>'
        html += '</div>';
        html += '</div>';
        html += '</fieldset>';

        $("#"+loc+"-input-container").append(html);
    };

    function remove_navigation_inputs(id, loc){
        $("#"+loc+"_button_"+id).remove();
    }

    function makeid(length) {
        var result           = '';
        var characters       = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
        var charactersLength = characters.length;
        for ( var i = 0; i < length; i++ ) {
            result += characters.charAt(Math.floor(Math.random() * charactersLength));
        }
        return result;
    }
    </script>
@endpush