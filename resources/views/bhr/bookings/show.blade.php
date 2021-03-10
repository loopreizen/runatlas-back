@extends('bhr.layouts.showview')

@section('title')
    {{ ucfirst(__('view')) }}
@endsection

{{-- @section('breadcrumbs')
    {{ Breadcrumbs::render('bhr-booking-show', $booking) }}	
@endsection --}}

@section('title-navigation')
<div class="button-group small">
    <button class="dropdown button clear" data-toggle="go-back-option-dropdown">
        @icon('b-arrow-left') {{ __('back') }}
    </button>

</div>

<div class="dropdown-pane" id="go-back-option-dropdown" data-dropdown data-position="bottom" data-alignment="right" data-close-on-click="true">
    <ul class="vertical menu">
        <li><a href="{{ route('bhr-booking-home', $wp->uuid) }}">@icon('b-arrow-left') {{ __('home') }}</a></li>
        <li><a href="{{ route('bhr-booking-home', [$wp->uuid, $booking->uuid]) }}">@icon('b-arrow-left') {{ __('isolated home') }}</a></li>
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
            {{-- <li><a href="{{ route('bhr-destinations-show', [$wp->uuid, $booking->uuid]) }}">@icon('b-map') {{ __('view destination') }}</a></li>
            <li><a href="{{ route('bhr-bookings-daybyday', [$wp->uuid, $booking->uuid]) }}">@icon('b-calendar') {{ __('edit day by day') }}</a></li>
            <li><a href="{{ route('bhr-media-home') }}">@icon('b-folder') {{ __('media') }}</a></li>
            <li><a href="{{ route('bhr-bookings-copy', [$wp->uuid, $booking->uuid]) }}">@icon('b-copy') {{ __('copy booking') }}</a></li> --}}

            {{-- <li><a class="button warning" href="{{ route('bhr-bookings-edit', [$wp->uuid, $booking->uuid]) }}">@icon('b-pencil') {{ __('edit') }}</a></li> --}}
        </ul>
    </div>
</div>

<div class="grid-x grid-padding-x grid-padding-y">
	<div class="large-6 cell">
        <fieldset class="fieldset">
            <div class="grid-x grid-padding-x">
                <div class="cell large-8">
                    <div class="grid-x grid-padding-x">
                        <div class="cell auto">
                            <ul class="menu vertical">
                                <li><h5>{{ ucfirst(__('duration')) }}: {{ $booking->duration }} nights</h5></li>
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
                                    </svg> {{ Carbon\Carbon::parse($booking->departure_date)->formatLocalized('%a, %d %B %Y') }} 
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
                                    </svg> {{ Carbon\Carbon::parse($booking->homecoming_date)->formatLocalized('%a, %d %B %Y') }}
                                </li>
                            </ul>
                        </div>

                        <div class="cell auto">
                            <ul class="menu vertical">
                                <li><h5>{{ ucfirst(__('contact info')) }}</h5></li>
                                <li>
                                     {{ $booking->email }}
                                </li>
                                <li>
                                    {{ $booking->phone }}
                               </li>
                            </ul>
                        </div>
                    </div>

                    <div class="grid-x grid-padding-x">
                        <div class="cell auto">
                            <br>
                            <strong>Link to arrangment</strong>
                            <p>
                                @icon('b-link') <a href="{{ $wp->url }}/{{ $booking->url_slug }}/{{ \Carbon\Carbon::parse($booking->event_date)->format('j-M-Y') }}/{{ $booking->duration }}-nights" target="_blank">{{ $wp->url }}/{{ $booking->url_slug }}/{{ \Carbon\Carbon::parse($booking->event_date)->format('j-M-Y') }}/{{ $booking->duration }}-nights</a>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="cell large-4">
                    <div class="float-right text-right">
                        Total Price
                        <div class="stat">
                            € {{ price($booking->price_total, true) }}
                        </div>
                        <br>
                        <ul class="menu vertical">
                            {{-- <li><span class="label {!! $booking->offline ? "alert" : "secondary" !!}">offline</span></li>
                            <li><span class="label {!! $booking->limited ? "warning" : "secondary" !!}">limited</span></li>
                            <li><span class="label {!! $booking->spotlight ? "cta" : "secondary" !!}">spotlight</span></li>
                            <li><span class="label {!! $booking->pre_sign_up ? "cta" : "secondary" !!}">pre sign-up</span></li>
                            <li><span class="label {!! $booking->no_date_known ?: "secondary" !!}">No Date Known</span></li> --}}
                            {{-- <li><span class="label {!! $booking->allotment ?: "secondary" !!}"> allotment</span></li> --}}
                        </ul>
                    </div>
                </div>
            </div>
        </fieldset>

        <div class="grid-x grid-padding-x">
            <div class="cell auto">
                <fieldset class="fieldset">
                <legend class="h5">In Case of Emergency</legend>
                <div class="grid-x grid-padding-x">
                    <div class="cell large-4">
                        <strong>Name</strong>
                        <p>{{ ucfirst($booking->ice_title) }} {{ ucfirst($booking->ice_first_name) }} {{ ucfirst($booking->ice_last_name) }}</p>
                    </div>
                    <div class="cell auto">
                        <strong>E-Mail</strong>
                        @if ($booking->ice_email != null)
                        <a href="mailto:{!! $booking->ice_email !!}">{{ ucfirst($booking->ice_email) }}</a>
                        @else
                        <p style="font-weight: bold; color: #cc4b37">NO EMAIL</p>
                        @endif
                    </div>
                    <div class="cell auto">
                        <strong>Phonenumber</strong>
                        @if ($booking->ice_phone != null)
                        <a href="mailto:{!! $booking->ice_phone !!}">{{ ucfirst($booking->ice_phone) }}</a>
                        @else
                        <p style="font-weight: bold; color: #cc4b37">NO EMAIL</p>
                        @endif
                    </div>
                </div>
                </fieldset>

                <fieldset class="fieldset">
                    <legend class="h5">Travelers</legend>
                    <div class="grid-x grid-padding-x">
                        @foreach ($booking->travelers as $traveler)
                        <div class="cell large-3">
                            <strong>Name</strong>
                            <p>{!! $traveler->first_name !!} {!! $traveler->last_name !!}</p>
                        </div>
                        <div class="cell large-3">
                            <strong>Date of Birth</strong>
                            <p>{!! Carbon\Carbon::parse($traveler->date_of_birth)->formatLocalized('%d %b %Y') !!}</p>
                        </div>
                        <div class="cell large-3">
                            <strong>Phonenumber</strong>
                            @if ($traveler->phone != null)
                                <p>{!! $traveler->phone !!}</p>
                            @else
                                <p style="font-weight: bold; color: #cc4b37">NO PHONE</p>
                            @endif
                        </div>
                        <div class="cell large-3">
                            <strong>Email</strong>
                            @if ($traveler->email != null)
                                <p>{{ $traveler->email ?? "NO INFO" }}</p>
                            @else
                                <p style="font-weight: bold; color: #cc4b37">NO EMAIL</p>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </fieldset>
                {{-- <fieldset class="fieldset">
                    <div class="grid-x grid-padding-x large-up-3">
                        <div class="cell">
                            <strong>Intro text</strong>
                            <p>{!! words($booking->intro, 40) ?? "NO INTRO TEXT FOUND" !!}</p>
                        </div>
                        <div class="cell">
                            <strong>Description</strong>
                            <p>{!! words($booking->description, 40) ?? "NO DESCRIPTION FOUND" !!}</p>
                        </div>
                        <div class="cell">
                            <strong>Pasta party</strong>
                            <p>{!! words($booking->pasta, 40) ?? "NO PASTA PARTY TEXT FOUND" !!}</p>
                        </div>
                    </div>
                </fieldset> --}}

                {{-- <fieldset class="fieldset">
                    <div class="grid-x grid-padding-x large-up-2">
                        <div class="cell">
                            <strong>Expo</strong>
                            {!! words($booking->expo, 40) ?? "NO EXPO TEXT FOUND" !!}
                        </div>
                        <div class="cell">
                            <strong>Course</strong>
                            {!! words($booking->course, 40) ?? "NO COURSE TEXT FOUND" !!}
                        </div>
                        <div class="cell">
                            <strong>Warming Up video</strong>
                            {!! $booking->warming_up !!}
                        </div>
                    </div>
                </fieldset> --}}
            </div>
        </div>
	</div>
	<div class="auto cell">
        <div class="grid-x grid-padding-x grid-padding-y">
            <div class="cell small-12">
                <h4 class="type-sidelines soft"><span>{{ ucfirst(__('hotels')) }}</span></h4>
                    {{-- @if ($booking->hotels->count() === 0)
                        {{ ucfirst(__('this destination has no hotels')) }}
                        <a href="{{ route('bhr-hotels-create', $booking->destination->uuid) }}" class="button success">@icon('b-plus') {{ __('create one first') }}!</a>
                    @else --}}
                @bhrtable
                    @slot('thead')
                    <th>{{ ucfirst(__('hotel name')) }}</th>
                    <th>{{ ucfirst(__('roomtype')) }}</th>
                    <th>{{ ucfirst(__('travelers')) }}</th>
                    <th>{{ ucfirst(__('nights')) }}</th>
                    <th>{{ ucfirst(__('Total Price')) }}</th>
                    @endslot
                        @foreach ($booking->hotel_rooms as $room)
                        {{-- <tr class="{{ $hotel->package->sold_out ? "sold-out" : "" }}"> --}}
                            <td>{{ $room->hotel->name }}</td>
                            <td>{{ $room->room_type }}</td>
                            <td>
                            @foreach ($room->travelers as $traveler)
                                {{ $traveler->first_name }}
                            @endforeach
                            </td>
                            {{-- <td>{{ $room->travelers }}</td> --}}
                            <td>{{ $room->booked_nights }}</td>
                            {{-- <td>{{ $hotel->package->pretty_single_room_fee }}</td> --}}
                            <td>€ {{ price($room->truetotal, true) }}</td>
                        </tr>
                        @endforeach
                        {{-- <tr>
                            <td colspan="4" class="text-center">
                                {{ ucfirst(__('no hotels found. add an hotel to this booking')) }}!
                            </td>
                        </tr> --}}
                @endbhrtable
                {{-- @endif --}}
            </div>
            @if ($booking->transports != null)
            <div class="cell small-12">
                <h4 class="type-sidelines soft"><span>{{ ucfirst(__('Transport')) }}</span></h4>
                @bhrtable
                    @slot('thead')
                    <th>{{ ucfirst(__('traveler')) }}</th>
                    <th>{{ ucfirst(__('flight')) }}</th>
                    <th>{{ ucfirst(__('departure')) }}</th>
                    <th>{{ ucfirst(__('homecoming')) }}</th>
                    <th>{{ ucfirst(__('price')) }}</th>
                    <th>{{ ucfirst(__('transfer price')) }}</th>
                    @endslot
                    @foreach ($booking->transports as $transport)
                    <tr>
                        <td>
                            <h6 class="dashboard-table-text">{{ $transport->traveler->first_name }}</h6>
                            <span class="dashboard-table-timestamp">{{ $transport->traveler->last_name }}</span>
                        </td>
                        <td>
                            <h6 class="dashboard-table-text">{{ $transport->organizer }}</h6>
                            <span class="dashboard-table-timestamp">{{ $transport->base_haven }} @icon('b-arrow-right') {{ $transport->foreign_haven }}</span>

                        </td>
                        <td>
                            <h6 class="dashboard-table-text">{{ Carbon\Carbon::parse($transport->departure_from_date)->formatLocalized('%d %b %Y') }}</h6>
                            <span class="dashboard-table-timestamp">{{ Carbon\Carbon::parse($transport->departure_from_date)->format('H:i') }} @icon('b-arrow-right') {{ Carbon\Carbon::parse($transport->departure_till_date)->format('H:i') }}</span>
                        </td>
                        <td>
                            <h6 class="dashboard-table-text">{{ Carbon\Carbon::parse($transport->homecoming_from_date)->formatLocalized('%d %b %Y') }}</h6>
                            <span class="dashboard-table-timestamp">{{ Carbon\Carbon::parse($transport->homecoming_from_date)->format('H:i') }} @icon('b-arrow-right') {{ Carbon\Carbon::parse($transport->homecoming_till_date)->format('H:i') }}</span>
                        </td>
                        <td>€ {{ price($transport->price, true) }}</td>
                        @if ($transport->transfer_price != NULL)
                            <td>€ {{ price($transport->transfer_price, true) }}</td>
                        @else
                            <td style="font-weight: bold; color: #cc4b37">NO TRANSFER</td>
                        @endif
                    </tr>
                    @endforeach
                @endbhrtable
            </div>
            @endif
            <div class="cell small-12">
                <h4 class="type-sidelines soft"><span>{{ ucfirst(__('Bibs')) }}</span></h4>
                @bhrtable
                    @slot('thead')
                    <th>{{ ucfirst(__('traveler')) }}</th>
                    <th>{{ ucfirst(__('type')) }}</th> 
                    <th>{{ ucfirst(__('finish time')) }}</th>
                    <th>{{ ucfirst(__('shirt size')) }}</th>
                    <th>{{ ucfirst(__('price')) }}</th>

                    @endslot

                    @foreach ($booking->bibs as $bib)                    
                    <tr>
                        <td>
                            <h6 class="dashboard-table-text">{{ $bib->traveler->first_name }}</h6>
                            <span class="dashboard-table-timestamp">{{ $bib->traveler->last_name }}</span>
                        </td>
                        <td>
                            <h6 class="dashboard-table-text">{{ $bib->arrangement->name }}</h6>
                            <span class="dashboard-table-timestamp">{{ $bib->arrangement->url_slug }}</span>
                        </td>
                        @if ($bib->traveler->finish_time != null)
                            <td>{{ $bib->traveler->finish_time }}</td>
                        @else
                            <td style="font-weight: bold; color: #cc4b37">NO FINISH TIME</td>
                        @endif
                        @if ($bib->traveler->shirt_size != null)
                            <td>{{ $bib->traveler->shirt_size }}</td>
                        @else
                            <td style="font-weight: bold; color: #cc4b37">NO SHIRT SIZE</td>
                        @endif
                        <td>€ {{ price($bib->price, true) }}</td>                 {{-- @endif --}}
                    </tr>
                    @endforeach
                @endbhrtable
            </div>
        </div>
	</div>
</div>

@endsection
