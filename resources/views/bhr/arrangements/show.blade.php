@extends('bhr.layouts.showview')

@section('title')
    {{ ucfirst(__('view')) }} {{$wp->name}} > <a href="{{ $wp->url }}/{{ $arrangement->url_slug }}/{{ \Carbon\Carbon::parse($arrangement->event_date)->format('j-M-Y') }}/{{ $arrangement->duration }}-nights" target="_blank">{{ "{$arrangement->destination->name}" }} {{ $arrangement->distance->name ?? "not set yet"}}</a>
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('bhr-arrangements-show', $arrangement) }}	
@endsection

@section('title-navigation')
<div class="button-group small">
    <button class="dropdown button clear" data-toggle="go-back-option-dropdown">
        @icon('b-arrow-left') {{ __('back') }}
    </button>

</div>

<div class="dropdown-pane" id="go-back-option-dropdown" data-dropdown data-position="bottom" data-alignment="right" data-close-on-click="true">
    <ul class="vertical menu">
        <li><a href="{{ route('bhr-arrangements-home', $wp->uuid) }}">@icon('b-arrow-left') {{ __('home') }}</a></li>
        <li><a href="{{ route('bhr-arrangements-home', [$wp->uuid, $arrangement->destination->uuid]) }}">@icon('b-arrow-left') {{ __('isolated home') }}</a></li>
    </ul>
</div>
@endsection

@push('style')
	<style type="text/css">
		.sold-out{
			text-decoration: line-through;
			background-color: #FFDEDE;
		}
	</style>
@endpush

@section('content')

<div class="grid-x grid-padding-x">
    <div class="cell auto">
        <div class="text-right">
            <p class="lead">Quick menu</p>
        </div>
        <ul class="menu align-right">
            <li><a href="{{ route('bhr-destinations-show', [$wp->uuid, $arrangement->destination->uuid]) }}">@icon('b-map') {{ __('view destination') }}</a></li>
            <li><a href="{{ route('bhr-arrangements-daybyday', [$wp->uuid, $arrangement->uuid]) }}">@icon('b-calendar') {{ __('edit day by day') }}</a></li>
            <li><a href="{{ route('bhr-media-home') }}">@icon('b-folder') {{ __('media') }}</a></li>
            <li><a href="{{ route('bhr-arrangements-copy', [$wp->uuid, $arrangement->uuid]) }}">@icon('b-copy') {{ __('copy arrangement') }}</a></li>

            <li><a class="button warning" href="{{ route('bhr-arrangements-edit', [$wp->uuid, $arrangement->uuid]) }}">@icon('b-pencil') {{ __('edit') }}</a></li>
        </ul>
    </div>
</div>

<div class="grid-x grid-padding-x grid-padding-y">
	<div class="large-8 cell">
        <fieldset class="fieldset">
            <div class="grid-x grid-padding-x">
                <div class="cell large-8">
                    <div class="grid-x grid-padding-x">
                        <div class="cell auto">
                            <ul class="menu vertical">
                                <li><h5>{{ ucfirst(__('duration')) }}: {{ $arrangement->duration }} nights</h5></li>
                                <li>
                                    <svg version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                        width="1.5rem" height="1.5rem" viewBox="0 0 371.656 371.656" style="enable-background:new 0 0 371.656 371.656; vertical-align: sub;"
                                        xml:space="preserve">
                                        <g>
                                            <g>
                                                <g>
                                                    <path d="M37.833,212.348c-0.01,0.006-0.021,0.01-0.032,0.017c-4.027,2.093-5.776,6.929-4.015,11.114
                                                        c1.766,4.199,6.465,6.33,10.787,4.892l121.85-40.541l-22.784,37.207c-1.655,2.703-1.305,6.178,0.856,8.497
                                                        c2.161,2.318,5.603,2.912,8.417,1.449l23.894-12.416c0.686-0.356,1.309-0.823,1.844-1.383l70.785-73.941l87.358-45.582
                                                        c33.085-17.835,29.252-31.545,27.29-35.321c-1.521-2.928-4.922-6.854-12.479-8.93c-7.665-2.106-18.021-1.938-31.653,0.514
                                                        c-4.551,0.818-7.063,0.749-9.723,0.676c-9.351-0.256-15.694,0.371-47.188,16.736L90.788,164.851l-66.8-34.668
                                                        c-2.519-1.307-5.516-1.306-8.035,0.004l-11.256,5.85c-2.317,1.204-3.972,3.383-4.51,5.938c-0.538,2.556,0.098,5.218,1.732,7.253
                                                        l46.364,57.749L37.833,212.348z"/>
                                                    <path d="M355.052,282.501H28.948c-9.17,0-16.604,7.436-16.604,16.604s7.434,16.604,16.604,16.604h326.104
                                                        c9.17,0,16.604-7.434,16.604-16.604C371.655,289.934,364.222,282.501,355.052,282.501z"/>
                                                </g>
                                            </g>
                                        </g>
                                    </svg> {{ Carbon\Carbon::parse($arrangement->departure_date)->formatLocalized('%a, %d %B %Y') }} 
                                </li>
                                <li>
                                    <svg version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                        width="1.5rem" height="1.5rem" viewBox="0 0 361.228 361.228" style="enable-background:new 0 0 361.228 361.228; vertical-align: sub;"
                                        xml:space="preserve">
                                        <g>
                                            <g>
                                                <g>
                                                    <path d="M12.348,132.041c-0.012-0.001-0.023-0.003-0.036-0.005c-4.478-0.737-8.776,2.086-9.873,6.494
                                                        c-1.102,4.419,1.384,8.941,5.706,10.379l121.85,40.542l-40.533,16.141c-2.944,1.173-4.746,4.165-4.404,7.314
                                                        c0.34,3.151,2.741,5.688,5.87,6.203l26.57,4.373c0.763,0.125,1.541,0.125,2.304-0.002l100.975-16.795l97.254,15.842
                                                        c37.176,5.542,42.321-7.729,43.012-11.931c0.537-3.256,0.166-8.438-4.641-14.626c-4.875-6.279-13.269-12.348-25.652-18.553
                                                        c-4.135-2.072-6.104-3.632-8.188-5.284c-7.334-5.807-12.791-9.106-47.809-14.871L83.206,125.736L50.492,57.958
                                                        c-1.234-2.556-3.634-4.351-6.436-4.812l-12.517-2.061c-2.577-0.424-5.208,0.329-7.168,2.053
                                                        c-1.962,1.724-3.048,4.236-2.958,6.845l2.525,74.013L12.348,132.041z"/>
                                                    <path d="M342.707,277.051H16.604C7.434,277.051,0,284.484,0,293.654s7.434,16.604,16.604,16.604h326.103
                                                        c9.17,0,16.605-7.436,16.605-16.604S351.877,277.051,342.707,277.051z"/>
                                                </g>
                                            </g>
                                        </g>
                                    </svg> {{ Carbon\Carbon::parse($arrangement->homecoming_date)->formatLocalized('%a, %d %B %Y') }}
                                </li>
                            </ul>
                        </div>
                        <div class="cell auto">
                            <ul class="menu vertical">
                                <li><h5>{{ ucfirst(__('Bookable range')) }}</h5></li>
                                <li><svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                        viewBox="0 0 512 512" style="enable-background:new 0 0 512 512; vertical-align: middle;" width="2.5rem" xml:space="preserve">
                                        <g>
                                            <g>
                                                <g>
                                                    <path d="M477.261,190.805H367.065l-79.761-79.76c-1.951-15.542-15.241-27.609-31.304-27.609
                                                        c-16.064,0-29.353,12.066-31.305,27.609l-79.761,79.76H34.739C15.584,190.805,0,206.389,0,225.544v168.28
                                                        c0,19.156,15.584,34.739,34.739,34.739h442.523c19.156,0,34.739-15.584,34.739-34.739v-168.28
                                                        C512,206.389,496.416,190.805,477.261,190.805z M256.001,101.283c7.562,0,13.715,6.152,13.715,13.715
                                                        c0,7.562-6.152,13.715-13.715,13.715c-7.563,0-13.715-6.152-13.715-13.715C242.284,107.435,248.438,101.283,256.001,101.283z
                                                        M229.255,131.724c5.587,8.9,15.484,14.835,26.746,14.835c11.262,0,21.159-5.933,26.745-14.835l59.082,59.081H170.172
                                                        L229.255,131.724z M494.154,393.824c0,9.315-7.578,16.893-16.893,16.893H34.739c-9.315,0-16.893-7.578-16.893-16.893v-168.28
                                                        c0-9.315,7.578-16.893,16.893-16.893h442.523c9.315,0,16.893,7.578,16.893,16.893V393.824z"/>
                                                    <path d="M136.247,258.454h-8.656c-16.33,0-29.616,13.286-29.616,29.616V331.3c0,16.33,13.286,29.616,29.616,29.616h8.656
                                                        c16.33,0,29.616-13.286,29.616-29.616v-43.231C165.862,271.739,152.576,258.454,136.247,258.454z M148.016,331.299
                                                        c0,6.49-5.28,11.77-11.77,11.77h-8.656c-6.49,0-11.77-5.28-11.77-11.77v-43.231c0-6.49,5.28-11.77,11.77-11.77h8.656
                                                        c6.49,0,11.77,5.28,11.77,11.77V331.299z"/>
                                                    <path d="M225.225,258.454h-35.606c-4.928,0-8.923,3.995-8.923,8.923v84.615c0,4.928,3.995,8.923,8.923,8.923
                                                        s8.923-3.995,8.923-8.923v-28.381h26.683c12.88,0,23.359-10.479,23.359-23.358v-18.441
                                                        C248.583,268.932,238.105,258.454,225.225,258.454z M230.737,300.253c0,3.04-2.473,5.512-5.513,5.512h-26.683v-29.466h26.683
                                                        c3.04,0,5.513,2.473,5.513,5.513V300.253z"/>
                                                    <path d="M405.102,258.454c-4.928,0-8.923,3.995-8.923,8.923v51.999l-33.438-56.54c-2.046-3.461-6.154-5.125-10.035-4.065
                                                        c-3.878,1.061-6.568,4.585-6.568,8.606v84.615c0,4.928,3.995,8.923,8.923,8.923s8.923-3.995,8.923-8.923v-51.999l33.438,56.54
                                                        c1.635,2.764,4.583,4.382,7.68,4.382c0.782,0,1.573-0.102,2.354-0.316c3.878-1.061,6.568-4.585,6.568-8.606v-84.615
                                                        C414.025,262.449,410.031,258.454,405.102,258.454z"/>
                                                    <path d="M322.381,276.299c4.928,0,8.923-3.995,8.923-8.923s-3.995-8.923-8.923-8.923h-50.042c-4.928,0-8.923,3.995-8.923,8.923
                                                        v84.615c0,4.928,3.995,8.923,8.923,8.923h50.042c4.928,0,8.923-3.995,8.923-8.923s-3.995-8.923-8.923-8.923h-41.119v-23.552
                                                        h16.098c4.928,0,8.923-3.995,8.923-8.923s-3.995-8.923-8.923-8.923h-16.098v-25.372H322.381z"/>
                                                </g>
                                            </g>
                                        </g>
                                    </svg> {{ Carbon\Carbon::parse($arrangement->bookable_from_date)->formatLocalized('%a, %d %B %Y') }}
                                </li>
                                <li>
                                    <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                        viewBox="0 0 463 463" width="2.5rem" style="enable-background:new 0 0 463 463; vertical-align: bottom;" xml:space="preserve">
                                        <g>
                                            <g>
                                                <g>
                                                    <path d="M431.5,220h-28.893L252.546,69.939C254.113,66.792,255,63.248,255,59.5c0-12.958-10.542-23.5-23.5-23.5
                                                        S208,46.542,208,59.5c0,3.748,0.887,7.292,2.454,10.439L60.393,220H31.5C14.131,220,0,234.131,0,251.5v144
                                                        C0,412.869,14.131,427,31.5,427h400c17.369,0,31.5-14.131,31.5-31.5v-144C463,234.131,448.869,220,431.5,220z M231.5,51
                                                        c4.687,0,8.5,3.813,8.5,8.5s-3.813,8.5-8.5,8.5s-8.5-3.813-8.5-8.5S226.813,51,231.5,51z M221.061,80.546
                                                        C224.208,82.113,227.752,83,231.5,83s7.292-0.887,10.439-2.454L381.393,220H81.607L221.061,80.546z M448,395.5
                                                        c0,9.099-7.402,16.5-16.5,16.5h-400c-9.098,0-16.5-7.401-16.5-16.5v-144c0-9.099,7.402-16.5,16.5-16.5h400
                                                        c9.098,0,16.5,7.401,16.5,16.5V395.5z"/>
                                                    <path d="M63.5,291c6.991,0,13.248,4.427,15.569,11.017c1.376,3.905,5.661,5.956,9.565,4.582c3.907-1.377,5.958-5.659,4.582-9.566
                                                        C88.785,284.452,76.843,276,63.5,276C46.131,276,32,290.131,32,307.5v32c0,17.369,14.131,31.5,31.5,31.5
                                                        c13.327,0,25.265-8.438,29.705-20.998c1.38-3.905-0.666-8.19-4.571-9.571c-3.905-1.379-8.19,0.666-9.571,4.571
                                                        C76.737,351.58,70.483,356,63.5,356c-9.098,0-16.5-7.402-16.5-16.5v-32C47,298.402,54.402,291,63.5,291z"/>
                                                    <path d="M151.5,356H119v-72.5c0-4.143-3.358-7.5-7.5-7.5c-4.142,0-7.5,3.357-7.5,7.5v80c0,4.143,3.358,7.5,7.5,7.5h40
                                                        c4.142,0,7.5-3.357,7.5-7.5S155.642,356,151.5,356z"/>
                                                    <path d="M191.5,276c-17.369,0-31.5,14.131-31.5,31.5v32c0,17.369,14.131,31.5,31.5,31.5s31.5-14.131,31.5-31.5v-32
                                                        C223,290.131,208.869,276,191.5,276z M208,339.5c0,9.098-7.402,16.5-16.5,16.5s-16.5-7.402-16.5-16.5v-32
                                                        c0-9.098,7.402-16.5,16.5-16.5s16.5,7.402,16.5,16.5V339.5z"/>
                                                    <path d="M263.5,316c-8.944,0-16.5-5.725-16.5-12.5c0-6.775,7.556-12.5,16.5-12.5c7.839,0,14.819,4.425,16.237,10.292
                                                        c0.973,4.025,5.023,6.5,9.052,5.528c4.026-0.973,6.501-5.025,5.528-9.052C291.27,285.155,278.309,276,263.5,276
                                                        c-17.369,0-31.5,12.337-31.5,27.5c0,15.163,14.131,27.5,31.5,27.5c8.944,0,16.5,5.725,16.5,12.5c0,6.775-7.556,12.5-16.5,12.5
                                                        c-7.839,0-14.819-4.425-16.237-10.292c-0.973-4.027-5.026-6.51-9.052-5.528c-4.026,0.973-6.501,5.025-5.528,9.052
                                                        C235.73,361.845,248.691,371,263.5,371c17.369,0,31.5-12.337,31.5-27.5C295,328.337,280.869,316,263.5,316z"/>
                                                    <path d="M351.5,291c4.142,0,7.5-3.357,7.5-7.5s-3.358-7.5-7.5-7.5h-40c-4.142,0-7.5,3.357-7.5,7.5v80c0,4.143,3.358,7.5,7.5,7.5
                                                        h40c4.142,0,7.5-3.357,7.5-7.5s-3.358-7.5-7.5-7.5H319v-25h24.5c4.142,0,7.5-3.357,7.5-7.5s-3.358-7.5-7.5-7.5H319v-25H351.5z"/>
                                                    <path d="M383.5,276h-8c-4.142,0-7.5,3.357-7.5,7.5v80c0,4.143,3.358,7.5,7.5,7.5h8c26.191,0,47.5-21.309,47.5-47.5
                                                        C431,297.309,409.691,276,383.5,276z M383.5,356H383v-65h0.5c17.92,0,32.5,14.579,32.5,32.5C416,341.421,401.42,356,383.5,356z"
                                                        />
                                                </g>
                                            </g>
                                        </g>
                                    </svg> {{ Carbon\Carbon::parse($arrangement->deadline)->formatLocalized('%a, %d %B %Y') }}
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="grid-x grid-padding-x">
                        <div class="cell auto">
                            <strong>Link to arrangement</strong>
                            <p>
                                @icon('b-link') <a href="{{ $wp->url }}/{{ $arrangement->url_slug }}/{{ \Carbon\Carbon::parse($arrangement->event_date)->format('j-M-Y') }}/{{ $arrangement->duration }}-nights" target="_blank">{{ $wp->url }}/{{ $arrangement->url_slug }}/{{ \Carbon\Carbon::parse($arrangement->event_date)->format('j-M-Y') }}/{{ $arrangement->duration }}-nights</a>
                            </p>
                        </div>
                    </div>

                    <div class="grid-x grid-padding-x">
                        <div class="cell auto">
                            <strong>Checks</strong><br>
                            <span class="label {{ $arrangement->isPublished() ?: "secondary" }}">Published</span>
                            <span class="label {{ $arrangement->isOnline() ?: "secondary" }}">Online</span>
                            <span class="label {{ $arrangement->isSoldOut() ?: "secondary" }}">Sold Out</span>
                            <span class="label {{ $arrangement->isCancelled() ?: "secondary" }}">Cancelled</span> <br>
                            <span class="label {{ $arrangement->isBookable() ?: "secondary" }}">Bookable</span>
                            <span class="label {{ $arrangement->isExpired() ?: "secondary" }}">Expired</span>
                            <span class="label {{ $arrangement->isPreSignUp() ?: "secondary" }}">Pre Sign Up</span> <br>
                            <span class="label {{ $arrangement->isSellable() ?: "secondary" }}">Sellable</span>
                            <span class="label {{ $arrangement->inSpotlight() ?: "secondary" }}">In Spotlight</span> <br>
                        </div>
                    </div>
                </div>
                <div class="cell large-4">
                    <div class="float-right text-right">
                        Price bib
                        <div class="stat">
                            € {{ price($arrangement->price, true) }}
                        </div>
                        <br>
                        <ul class="menu vertical">
                            <li><span class="label {!! $arrangement->concept ?: "secondary" !!}"> concept</span></li>
                            <li><span class="label {!! $arrangement->offline ? "alert" : "secondary" !!}"> offline</span></li>
                            <li><span class="label {!! $arrangement->sold_out ? "alert" : "secondary" !!}"> sold out</span></li>
                            <li><span class="label {!! $arrangement->cancelled ? "warning" : "secondary" !!}"> cancelled</span></li>
                            <li><span class="label {!! $arrangement->limited ? "warning" : "secondary" !!}"> limited</span></li>
                            <li><span class="label {!! $arrangement->spotlight ? "cta" : "secondary" !!}"> spotlight</span></li>
                            <li><span class="label {!! $arrangement->allotment ?: "secondary" !!}"> allotment</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </fieldset>

        <div class="grid-x grid-padding-x">
            <div class="cell auto">
                <fieldset class="fieldset">
                <div class="grid-x grid-padding-x">
                    <div class="cell large-4">
                        <strong>Including</strong>
                        <p>{!! $arrangement->including !!}</p>
                    </div>
                    <div class="cell large-4">
                        <strong>Excluding</strong>
                        <p>{!! $arrangement->excluding !!}</p>
                    </div>
                    <div class="cell large-4">
                        <strong>@icon('b-cloud') weather</strong>
                        <p>{{ $arrangement->weather ?? "NO WEATHER INFORMATION FOUND" }}</p>
                        <strong>@icon('b-medal') reminder</strong>
                        <p>{{ $arrangement->event_memory ?? "NO REMINDER FOUND" }}</p>
                    </div>
                </div>
                </fieldset>
                <fieldset class="fieldset">
                    <div class="grid-x grid-padding-x large-up-3">
                        <div class="cell">
                            <strong>Intro text</strong>
                            <p>{!! words($arrangement->intro, 40) ?? "NO INTRO TEXT FOUND" !!}</p>
                        </div>
                        <div class="cell">
                            <strong>Description</strong>
                            <p>{!! words($arrangement->description, 40) ?? "NO DESCRIPTION FOUND" !!}</p>
                        </div>
                        <div class="cell">
                            <strong>Pasta party</strong>
                            <p>{!! words($arrangement->pasta, 40) ?? "NO PASTA PARTY TEXT FOUND" !!}</p>
                        </div>
                    </div>
                </fieldset>

                <fieldset class="fieldset">
                    <div class="grid-x grid-padding-x large-up-2">
                        <div class="cell">
                            <strong>Expo</strong>
                            {!! words($arrangement->expo, 40) ?? "NO EXPO TEXT FOUND" !!}
                        </div>
                        <div class="cell">
                            <strong>Course</strong>
                            {!! words($arrangement->course, 40) ?? "NO COURSE TEXT FOUND" !!}
                        </div>
                        <div class="cell">
                            <strong>Warming Up video</strong>
                            {!! $arrangement->warming_up !!}
                        </div>
                    </div>
                </fieldset>
            </div>
        </div>
	</div>
	<div class="auto cell">
        <div class="grid-x grid-padding-x grid-padding-y">
            <div class="cell small-12">
                <h4 class="type-sidelines soft"><span>{{ ucfirst(__('hotels')) }}</span></h4>
                    @if ($arrangement->destination->hotels->count() === 0)
                        {{ ucfirst(__('this destination has no hotels')) }}
                        <a href="{{ route('bhr-hotels-create', $arrangement->destination->uuid) }}" class="button success">@icon('b-plus') {{ __('create one first') }}!</a>
                    @else
                @bhrtable
                    @slot('thead')
                    <th>{{ ucfirst(__('name')) }}</th>
                    <th>{{ ucfirst(__('price package')) }}</th>
                    {{-- <th>{{ ucfirst(__('single room fee')) }}</th> --}}
                    <th>{{ ucfirst(__('profit')) }}</th>
                    <th><a href="{{ route('bhr-arrangements-hotels-add', [$wp->uuid, $arrangement->uuid]) }}" class="text success">@icon('b-plus') {{ strtoupper(__('add')) }}</a></th>
                    @endslot
                    
                    @if ($arrangement->hotels->count() > 0)
                        @foreach ($arrangement->hotels as $hotel)
                        <tr class="{{ $hotel->package->sold_out ? "sold-out" : "" }}">
                            <td>{{ $hotel->name }}</td>
                            <td>{{ $hotel->package->pretty_price }}</td>
                            {{-- <td>{{ $hotel->package->pretty_single_room_fee }}</td> --}}
                            <td>{{ $hotel->package->pretty_profit }}</td>
                            <td>
                                <div class="button-group">
                                    <a href="{{ route('bhr-arrangements-hotels-edit', [$wp->uuid, $arrangement->uuid, $hotel->uuid]) }}" class="button clear warning">@icon('b-pencil')</a>
                                    <a href="{{ route('bhr-arrangements-hotels-remove', [$wp->uuid, $arrangement->uuid, $hotel->uuid]) }}" class="button clear alert">@icon('b-bin')</a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="4" class="text-center">
                                {{ ucfirst(__('no hotels found. add an hotel to this arrangement')) }}!
                            </td>
                        </tr>
                    @endif
                @endbhrtable
                @endif
            </div>
            <div class="cell small-12">
                <h4 class="type-sidelines soft"><span>{{ ucfirst(__('airports')) }}</span></h4>
                @bhrtable
                    @slot('thead')
                    <th>{{ ucfirst(__('name')) }}</th>
                    <th>{{ ucfirst(__('price')) }}</th>
                    <th><a href="{{ route('bhr-arrangements-airports-add', [$wp->uuid, $arrangement->uuid]) }}" class="text success">@icon('b-plus') {{ strtoupper(__('add')) }}</a></th>
                    @endslot

                    @if ($arrangement->airports->count() > 0)
                        @foreach ($arrangement->airports as $airport)
                            <tr>
                                <td>
                                    <h6 class="dashboard-table-text">{{ $airport->package->organizer }}</h6>
                                    <span class="dashboard-table-timestamp">{{ $airport->name }}</span>
                                </td>
                                <td>&euro; {{ $airport->package->price }}</td>
                                <td>
                                    <div class="button-group">
                                        <a href="{{ route('bhr-arrangements-airports-edit', [$wp->uuid, $arrangement->uuid, $airport->uuid]) }}" class="button clear warning">@icon('b-pencil')</a>
                                        <a href="{{ route('bhr-arrangements-airports-remove', [$wp->uuid, $arrangement->uuid, $airport->uuid, $airport->package->organizer]) }}" class="button clear alert">@icon('b-bin')</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="4" class="text-center">
                                {{ ucfirst(__('no airports found. add an airport to this arrangement')) }}!
                            </td>
                        </tr>
                    @endif
                @endbhrtable
            </div>
        </div>
	</div>
</div>

@endsection
