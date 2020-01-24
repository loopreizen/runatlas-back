@component('mail::message')
# Thank you for booking with us!

Dear {{ $booking->fullname }},  
  
Thank you for chosing {{ config('app.name') }} to be the organizer of you travel!
The trip you're going to make will be **{{ $booking->arrangement->destination->name }}**.

@component('mail::promotion')
Your correspondence number is 
#{{ $booking->code }}
@endcomponent

  
We will check the availability of the hotel and flight according to the current terms and conditions and will come back with the definitve booking on workdays within 24 - 48 hours.
You will receive the confirmation and the invoice via e-mail. The trip cannot be alterd in the meanwhile. 
If the trip is not available according to the current terms and conditions or prices, or not available in general, we will contact you as soon as possible.
  
You will receive your documents about the trip 2 to 3 weeks in advance of your departure.  
  
For more information, send an e-mail to <a href="mailto:{{ config('webprofile.contact.email') }}">{{ config('webprofile.contact.email') }}</a>

@component('mail::panel')
# Journey
@component('mail::table')
| Departure | Homecoming | Duration |
| :--- | :---: | ---: |
| {{ $booking->arrangement->departure_date }} | {{ $booking->arrangement->homecoming_date }} | {{ $booking->arrangement->duration+1 }} days |
@endcomponent
@if ($booking->airport)
___
## Flight
| Flying from | {{ $booking->airport->name }} |
|:--- | ---:|
| {{ $booking->airport_package->base_haven }} &#10140; {{ $booking->airport_package->foreign_haven }} | {{ $booking->airport_package->foreign_haven }} &#10140; {{ $booking->airport_package->base_haven }} |
| <small>{{ \Carbon\Carbon::parse($booking->airport_package->departure_from_date)->format('D, d M Y') }}</small> <br> {{ \Carbon\Carbon::parse($booking->airport_package->departure_from_date)->format('H:i') }} - {{ \Carbon\Carbon::parse($booking->airport_package->departure_till_date)->format('H:i') }} | <small>{{ \Carbon\Carbon::parse($booking->airport_package->homecoming_from_date)->format('D, d M Y') }}</small> <br> {{ \Carbon\Carbon::parse($booking->airport_package->homecoming_from_date)->format('H:i') }} - {{ \Carbon\Carbon::parse($booking->airport_package->homecoming_till_date)->format('H:i') }} |
@else
<br>
*You have chosen to take care for your own transport.*
@endif

@endcomponent

@component('mail::panel')
# Hotel
@if ($booking->traveler_count > 2)
Please note that our prices are based on a 2 person trip. Since you travel alone, there is a single room fee in check for the hotel.
@endif
### {{ $booking->hotel->name }} @for ($i = 0; $i < floor($booking->hotel->stars); $i++)<span class="star">&#9733;</span>@endfor

| | | |
| --- | --- | --- |
| <img src="http://placehold.it/150?text=pic+1"> | <img src="http://placehold.it/150?text=pic+2"> | <img src="http://placehold.it/150?text=pic+3"> |
{!! $booking->hotel->description !!}
<br>
This hotel includes | This hotel excludes
:--- | ---:
{!! $booking->hotel->including !!} | {!! $booking->hotel->excluding !!}

@endcomponent

@component('mail::panel')
## Party

@foreach ($booking->travelers as $traveler)
| {{ $traveler->fullname }} | {{ $traveler->leader ? ucfirst(__('party leader')) : '' }} |
| :--- | ---: |
| {{ ucfirst(__('type traveler')) }} | {{ $traveler->runner ? ucfirst(__('runner')) : ucfirst(__('supporter')) }} |
| {{ ucfirst(__('date of birth')) }} | {{ $traveler->date_of_birth }} |
| {{ ucfirst(__('phone number')) }} | {{ $traveler->phone }} |
| {{ ucfirst(__('e-mail address')) }} | {{ $traveler->email }} |
@if ($traveler->runner)
| {{ ucfirst(__('bib')) }} | {{ $traveler->bibs->distance }} |
| {{ ucfirst(__('shirt size')) }} | {{ $traveler->shirt_size }} |
| {{ ucfirst(__('finish time')) }} | {{ $traveler->finish_time }} |
@endif
| {{ ucfirst(__('travel insurance')) }} | {{ insurance_property($traveler->insurance, 'travel') ? "Y" : "N" }} |
| {{ ucfirst(__('cancellation insurance')) }} | {{ insurance_property($traveler->insurance, 'cancellation') ? "Y" : "N" }} |
| {{ ucfirst(__('injury insurance')) }} | {{ insurance_property($traveler->insurance, 'injury') ? "Y" : "N" }} |
| **{{ ucfirst(__('subtotal')) }}** | **&euro; {{ price($traveler->total_amount,true) }}** |
___
@endforeach

|  |  |
| :--- | ---: |
@foreach ($booking->travelers as $traveler)
| {{ $traveler->fullname }} | &euro; {{ price($traveler->total_amount,true) }} |
@endforeach
@if ($booking->insurance->total->policy_costs > 0)
| insurance policy costs | +&euro; {{ price($booking->insurance->total->policy_costs, true) }} |
@endif
| **Total** | **&euro; {{ price($booking->total, true) }}** | 

@endcomponent

@component('mail::panel')
## Billing & Contact information
**{{ $booking->fullname }}**  
*{{ $booking->fulladdress }}*  
*{{ $booking->phone }}*  
*{{ $booking->email }}*

___
### In case of emergency
**{{ $booking->icefullname }}**  
*{{ $booking->ice_phone }}*  
*{{ $booking->ice_email }}*
@endcomponent
  
We will contact you as soon as possible!

With sportive greetings,<br>
{{ config('app.name') }}
@endcomponent
