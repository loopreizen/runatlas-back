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

    <div class="grid-x grid-padding-x grid-padding-y" id="core-information" style="border-bottom: 1px solid #cacaca">
        <div class="large-3 cell">
            <h4 class="subheader">{{ $wp->name }} - {{ $wp->code }} Core</h4>
            <p class="lead">Basic information that this profile will use throughout the website</p>
        </div>
        <div class="large-9 xlarge-6 cell">
            <fieldset class="fieldset" style="margin-bottom: 0px;">
                <h4></h4>
                <div class="grid-x grid-padding-x">
                    <div class="cell large-8">
                        <div class="grid-x grid-padding-x">
                            <div class="cell auto">
                                <label for="locale">
                                    Locale <span class="text alert">@icon('b-star-of-life')</span>
                                    <input id="locale" name="locale" type="text" value="{{ $wp->locale }}" required>
                                </label>
                            </div>
                            <div class="cell auto">
                                <label for="locale">
                                    Profile type <span class="text alert">@icon('b-star-of-life')</span>
                                    <select id="type" name="type">
                                        <option value="full_domain">{{ __('full domain') }}</option>
                                        <option value="sub_domain">{{ __('sub domain') }}</option>
                                    </select>
                                </label>
                            </div>
                        </div>

                        <label for="url"> URL
                            <input type="text" name="url" id="url" value="{{ $wp->url }}">
                        </label>
                    </div>
                    <div class="cell large-4">
                        <label for="logo"> Logo
                            <input type="file" name="logo" id="logo">
                            <img src="http://placehold.it/600X200?text=logo" alt="">
                        </label>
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

    <div class="grid-x grid-padding-x grid-padding-y" id="header-information" style="border-bottom: 1px solid #cacaca;">
        <div class="cell large-3">
            <h4 class="subheader">Header</h4>
            <p class="lead">Buttons available in the header navigation of the website.</p>
        </div>
        <div class="cell large-9 xlarge-6">
            <fieldset class="fieldset" style="margin-bottom: 0px;">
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

    <div class="grid-x grid-padding-x grid-padding-y" id="footer-information" style="border-bottom: 1px solid #cacaca;">
        <div class="cell large-3">
            <h4 class="subheader">Footer</h4>
            <p class="lead">Buttons available in the footer navigation of the website.</p>
        </div>
        <div class="cell large-9 xlarge-6">
            <fieldset class="fieldset" style="margin-bottom: 0px;">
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
            <div class="fieldset-footer" style="background-color:#eee; margin-top: 0px; border: 1px solid #cacaca; border-top: 0px;">
                <div class="clearfix">
                    <div class="float-right">
                        <button class="button" type="submit" style="margin: 1.1rem;">Save</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid-x grid-padding-x grid-padding-y">
        <div class="cell large-3">
            <h4 class="subheader">Social media</h4>
            <p class="lead">Lorem ipsum dolor sit amet consectetur adipisicing elit. Molestiae aliquid est incidunt quas facere accusantium ipsa quod dolor quo temporibus quis vero recusandae molestias fugit, dolores voluptatem consectetur at ullam.</p>
        </div>
        <div class="cell large-9 xlarge-6">
            <fieldset class="fieldset" style="margin-bottom: 0px;">
                <div class="grid-x grid-padding-x grid-padding-y">
                    <div class="cell large-4 xlarge-2">
                        <label for="social-facebook">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" style="width: 1.5rem;">
                                <path id="facebook" d="M27.99993,5.32469v21.3509a1.32468,1.32468,0,0,1-1.32457,1.32461H20.5595V18.7061h3.11971l.46705-3.6221H20.5595V12.77145c0-1.0487.2912-1.76335,1.79509-1.76335l1.918-.00088V7.76765a25.66255,25.66255,0,0,0-2.79492-.14271c-2.76537,0-4.6586,1.688-4.6586,4.78787V15.084H13.69145v3.6221H16.8191v9.2941H5.32455a1.32452,1.32452,0,0,1-1.32462-1.32461V5.32469A1.32442,1.32442,0,0,1,5.32455,4.00007H26.67536A1.32457,1.32457,0,0,1,27.99993,5.32469Z" fill="#262626"/>
                            </svg>
                            Facebook
                        </label>
                    </div>
                    <div class="cell large-8 xlarge-10">
                        <input type="text" name="social[facebook]" placeholder="Facebook profile">
                    </div>

                    <div class="cell large-4 xlarge-2">
                        <label for="social-twitter">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" style="width: 1.5rem;">
                                <path id="twitter" d="M26.32865,10.20428c.01043.22891.01043.45778.01043.6867A15.18194,15.18194,0,0,1,2.99214,23.68808a10.26487,10.26487,0,0,0,1.26929.07283A10.70029,10.70029,0,0,0,10.8889,21.472a5.33486,5.33486,0,0,1-4.9836-3.70387,5.36636,5.36636,0,0,0,2.40336-.09364,5.34632,5.34632,0,0,1-4.2761-5.23331v-.07283a5.39627,5.39627,0,0,0,2.41374.6659A5.35659,5.35659,0,0,1,4.79205,5.90738,15.1498,15.1498,0,0,0,15.78924,11.484a5.89821,5.89821,0,0,1-.13524-1.21727,5.33642,5.33642,0,0,1,9.22847-3.65189,10.61188,10.61188,0,0,0,3.3918-1.2901A5.368,5.368,0,0,1,25.9229,8.27951a10.81127,10.81127,0,0,0,3.06924-.84274A10.868,10.868,0,0,1,26.32865,10.20428Z" fill="#262626"/>
                            </svg>
                            Twitter
                        </label>
                    </div>
                    <div class="cell large-8 xlarge-10">
                        <input type="text" name="social[twitter]" placeholder="Twitter profile">
                    </div>

                    <div class="cell large-4 xlarge-2">
                        <label for="social-linkedin">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" style="width: 1.5rem;">
                                <path id="linkedin" d="M26.22362,4H5.77133A1.75177,1.75177,0,0,0,3.99985,5.72983V26.26822A1.75294,1.75294,0,0,0,5.77133,28H26.22362a1.75631,1.75631,0,0,0,1.77653-1.73177V5.72983A1.75514,1.75514,0,0,0,26.22362,4ZM11.118,24.45115H7.55811V12.99771H11.118ZM9.33887,11.432a2.06388,2.06388,0,1,1,2.06281-2.06453A2.06444,2.06444,0,0,1,9.33887,11.432Zm15.112,13.01918h-3.5573V18.88134c0-1.32878-.02441-3.03719-1.84977-3.03719-1.85237,0-2.136,1.447-2.136,2.941v5.666H13.35058V12.99771h3.41471v1.56487h.04738a3.73973,3.73973,0,0,1,3.368-1.84993c3.60464,0,4.27018,2.37223,4.27018,5.456Z" fill="#262626"/>
                            </svg>
                            LinkedIn
                        </label>
                    </div>
                    <div class="cell large-8 xlarge-10">
                        <input type="text" name="social[linkedin]" placeholder="LinkedIn profile">
                    </div>

                    <div class="cell large-4 xlarge-2">
                        <label for="social-instagram">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" style="width: 1.5rem;">
                                <path id="instagram" d="M16,6.16216c3.20414,0,3.58366.01222,4.849.06995a6.64012,6.64012,0,0,1,2.22824.4132,3.97394,3.97394,0,0,1,2.27743,2.27743,6.64009,6.64009,0,0,1,.4132,2.22822c.05773,1.26538.06995,1.6449.06995,4.849s-.01222,3.58366-.06995,4.849a6.64012,6.64012,0,0,1-.4132,2.22824,3.97394,3.97394,0,0,1-2.27743,2.27743,6.64012,6.64012,0,0,1-2.22824.4132c-1.26518.05773-1.64466.06995-4.849.06995s-3.58384-.01222-4.849-.06995a6.64012,6.64012,0,0,1-2.22824-.4132,3.97394,3.97394,0,0,1-2.27743-2.27743,6.64009,6.64009,0,0,1-.4132-2.22822c-.05773-1.26538-.06995-1.6449-.06995-4.849s.01222-3.58366.06995-4.849a6.64012,6.64012,0,0,1,.4132-2.22824A3.97394,3.97394,0,0,1,8.92274,6.64531a6.64009,6.64009,0,0,1,2.22822-.4132c1.26538-.05773,1.6449-.06995,4.849-.06995M16,4c-3.259,0-3.66766.0138-4.94758.0722A8.80773,8.80773,0,0,0,8.13953,4.63,6.136,6.136,0,0,0,4.63,8.13953a8.80773,8.80773,0,0,0-.55779,2.91289C4.0138,12.33234,4,12.741,4,16s.0138,3.66766.0722,4.94758A8.80773,8.80773,0,0,0,4.63,23.86047,6.136,6.136,0,0,0,8.13953,27.37a8.80773,8.80773,0,0,0,2.91289.55779C12.33234,27.98621,12.741,28,16,28s3.66766-.01379,4.94758-.0722A8.80773,8.80773,0,0,0,23.86047,27.37,6.136,6.136,0,0,0,27.37,23.86047a8.80773,8.80773,0,0,0,.55779-2.91289C27.9862,19.66766,28,19.259,28,16s-.0138-3.66766-.0722-4.94758A8.80773,8.80773,0,0,0,27.37,8.13953,6.136,6.136,0,0,0,23.86047,4.63a8.80773,8.80773,0,0,0-2.91289-.55779C19.66766,4.0138,19.259,4,16,4Zm0,5.83784A6.16216,6.16216,0,1,0,22.16216,16,6.16216,6.16216,0,0,0,16,9.83784ZM16,20a4,4,0,1,1,4-4A4,4,0,0,1,16,20ZM22.40563,8.15437a1.44,1.44,0,1,0,1.44,1.44A1.44,1.44,0,0,0,22.40563,8.15437Z" fill="#262626"/>
                            </svg>
                            Instagram
                        </label>
                    </div>
                    <div class="cell large-8 xlarge-10">
                        <input type="text" name="social[instagram]" placeholder="Instagram profile">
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