<?php

namespace App\Http\Controllers\Site;

use App\Arrangement;
use App\ArrangementAirport;
use App\ArrangementHotel;
use App\Booking;
use App\Hotel;
use App\Http\Controllers\Controller;
use App\Http\Traits\Site\BookingTrait;
use App\Mail\Site\BookingMade;
use App\Mail\Site\BookingNotify;
use App\Repositories\Site\WebProfileRepository;
use App\WebProfile;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Ramsey\Uuid\Uuid;

class BookingController extends Controller
{
    use BookingTrait;

    /**
     * Display the booking in current state
     */
    public function create(Request $request)
    {
    	$arrangement = Arrangement::find($request->get('aid'));
    	$hotel = ArrangementHotel::where('hotel_uuid', $request->get('hotel_uuid'))->where('arrangement_uuid', $request->get('aid'))->first();

    	if ($request->get('transport') !== 'no') {
    		$airport = ArrangementAirport::where('airport_uuid', $request->get('transport'))->where('arrangement_uuid', $request->get('aid'))->first();
            if ($airport->transfer_included) {
                $transfer = '1';
            }elseif(!$airport->transfer_included && $airport->transfer_optional){
                $transfer= $request->get('transfer') ? '1' : '0' ;
            }else{
                $transfer= '0';
            }
    	}
    	$travelers = collect([
    		'adults' => (int)$request->get('adults'),
    		'children' => (int)$request->get('children'),
    		'total' => (int)$request->get('adults')+$request->get('children')
    	]);

    	$total_price = (double)0.00;
        $total_quant = (int)0;
    	foreach ($arrangement->distances as $distance) {
    		$bibs[$distance->cleanname]['quantity'] = (int)$request->get($distance->cleanname);
    		$bibs[$distance->cleanname]['price'] = $distance->package->price;
    		$bibs[$distance->cleanname]['total'] = (double)$distance->package->price*$request->get($distance->cleanname);
    		$total_price = $total_price + (double)$distance->package->price*$request->get($distance->cleanname);
            $total_quant = $total_quant + (int)$request->get($distance->cleanname);
    	}
    	$bibs['total']['price'] = $total_price;
        $bibs['total']['quantity'] = $total_quant;

    	$bibs = collect($bibs);

    	return view('site.bookings.create', compact('request', 'arrangement', 'travelers', 'bibs', 'hotel', 'airport', 'transfer'));
    }

    /**
     * Store the booking
     */
    public function store(Request $request)
    {
        $profile = WebProfile::where('uuid', config('app.uuid'))->first(['code']);
        $code = $profile->code.'-'.strtoupper(Str::random(4)).'-'.strtoupper(Str::random(4));
        $uuid = Uuid::uuid1()->toString();

    	$booking = new Booking();
        $booking->uuid = $uuid;
        $booking->code = $code;
        $booking->arrangement_uuid = $request->arrangement_uuid;
        $booking->arrangement_hotel_uuid = $request->arrangement_hotel_uuid;
        $booking->hotel_pivot_id = $request->hotel_pivot_id;
        if ($request->arrangement_airport_uuid) {
            $a_a = ArrangementAirport::where('id', $request->airport_pivot_id)->firstOrFail();

            $booking->arrangement_airport_uuid = $request->arrangement_airport_uuid;
            $booking->airport_pivot_id = $request->airport_pivot_id;
            $booking->transfer = $request->transfer;
            $booking->transfer_price = $a_a->transfer_price;
        }
        $booking->traveler_count = $request->traveler_count;
        $booking->adults = $request->adults;
        $booking->children = $request->children;
        $booking->bibs = json_decode($request->bibs);

        $saved = $booking->save();

        # If the booking is created, store the code in a session to verify the booking later on.
        if ($saved) {
            $request->session()->put('booking_uuid', $uuid);
            return redirect()->route('site-bookings-travelers-create', $uuid);
        }else{
            abort(500);
        }
    }

    /**
     * Form to update the booking
     */
    public function edit(Booking $booking)
    {
        if ($this->checkHealth($booking)) {
            $this->calculate_total($booking);

            
            return view('site.bookings.edit', compact('booking'));
        }else{
            return redirect()->route('home');
        }
    }

    /**
     * Update the booking with the last info.
     * Send an mail to the customer with the information what they just booked.
     * Send an notification to de helpdesk with the information of the booking.
     * @return void
     */
    public function update(Booking $booking, Request $request)
    {
        if ($this->checkHealth($booking)) {
            
            $booking->ice_title = $request->ice_title;
            $booking->ice_first_name = $request->ice_first_name;
            $booking->ice_last_name = $request->ice_last_name;
            $booking->ice_phone = $request->ice_phone;
            $booking->ice_email = $request->ice_email;
            $booking->comments = $request->comments;

            $saved = $booking->save();

            if ($saved) {
                # Send Email to customer
                Mail::to(config('mail.dev.address'))->send(new BookingMade($booking));

                # Send notification to Support
                Mail::to(config('mail.dev.address'))->send(new BookingNotify($booking));

                # After send email, update booking with mail send and completed.
                $booking->mail_send = true;
                $booking->completed = true;
                $booking->save();

                return redirect()->route('site-bookings-show', $booking->uuid);
            }

            return "Whoopsie doopsie, you made a oopsie!";

        }
    }

    /**
     * Thank the customer with trusting us with thier vacation and show them
     * some information about the booking they've made.
     */
    public function show()
    {
        if (session()->has('booking_uuid')) {
            $booking = Booking::where('uuid', session('booking_uuid'))->first();
            return view('site.bookings.show', compact('booking'));
        }else{
            return redirect()->route('home');
        }
    }
}
