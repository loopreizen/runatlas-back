@component('mail::message')

@component('mail::promotion')
@component('mail::table')
A booking has been made
# **{{ $booking->code }}**
| {{ $booking->arrangement->destination->name }} | Party of {{ $booking->traveler_count }} |
|:--- | ---:|
| Adults | {{ $booking->adults }} |
| Children | {{ $booking->children }} |
| **Hotel** | {{ $booking->hotel->name }} @for ($i = 0; $i < floor($booking->hotel->stars); $i++)<span class="star">&#9733;</span>@endfor |
| **Transport** | {{ ($booking->airport !== null) ? "Flight" : "Own" }} |
| **Needed bibs** |	@foreach ($booking->bibs as $bib => $value) {!! $bib !== 'total' ? "$bib : $value->quantity <br>" : "" !!} @endforeach |
| **Insurances** | @foreach ($booking->insurance as $ins => $value) {!! $ins !== 'total' ? "$ins : $value->quantity <br>" : "" !!} @endforeach |
@endcomponent

@if ($booking->airport)

# Flight
| {{ $booking->airport->name }} |  |
|:--- |:--- |
| {{ $booking->airport_package->base_haven }} &#10140; {{ $booking->airport_package->foreign_haven }} | {{ $booking->airport_package->foreign_haven }} &#10140; {{ $booking->airport_package->base_haven }} |
| <small>{{ \Carbon\Carbon::parse($booking->airport_package->departure_from_date)->format('D, d M Y') }}</small> <br> {{ \Carbon\Carbon::parse($booking->airport_package->departure_from_date)->format('H:i') }} - {{ \Carbon\Carbon::parse($booking->airport_package->departure_till_date)->format('H:i') }} | <small>{{ \Carbon\Carbon::parse($booking->airport_package->homecoming_from_date)->format('D, d M Y') }}</small> <br> {{ \Carbon\Carbon::parse($booking->airport_package->homecoming_from_date)->format('H:i') }} - {{ \Carbon\Carbon::parse($booking->airport_package->homecoming_till_date)->format('H:i') }} |
@endif
@endcomponent
<br>
# Traveling Party

@foreach ($booking->travelers as $traveler)
@if ($traveler->leader)
@component('mail::panel')
{!! $traveler->leader ? '<small>*Party leader*</small>' : '' !!}
@endif
@component('mail::table')
| {{ $traveler->fullname }} | {{ $traveler->runner ? "Runner" : "Supporter" }} |
|:--- | ---:|
| First name | {{ $traveler->first_name }} |
| Last name | {{ $traveler->last_name }} |
| Date of birth | {{ $traveler->date_of_birth }} |
| E-mail address | <a href="mailto:{{ $traveler->email }}">{{ $traveler->email }}</a> |
| Phone number | {{ $traveler->phone }} |
@if ($traveler->runner)
| Bib | {{ $traveler->bibs->distance }} | 
| T-shirt size | {{ $traveler->shirt_size }} |
| Finish time | {{ $traveler->finish_time }} |
@endif
| {{ ucfirst(__('travel insurance')) }} | {{ insurance_property($traveler->insurance, 'travel') ? "Y" : "N" }} |
| {{ ucfirst(__('cancellation insurance')) }} | {{ insurance_property($traveler->insurance, 'cancellation') ? "Y" : "N" }} |
| {{ ucfirst(__('injury insurance')) }} | {{ insurance_property($traveler->insurance, 'injury') ? "Y" : "N" }} |
| Subtotal | &euro; {{ price($traveler->total_amount, true) }} |
@endcomponent
@if ($traveler->leader)
@endcomponent
@endif
<br>
@endforeach
___
Total &euro; {{ $booking->total }}
<br><br>
With sportive greetings,<br>
{{ config('app.name') }}
@endcomponent
