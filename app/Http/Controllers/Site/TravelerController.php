<?php

namespace App\Http\Controllers\Site;

use App\Booking;
use App\Http\Controllers\Controller;
use App\Http\Traits\Site\BookingTrait;
use App\Traveler;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Ramsey\Uuid\Uuid;

class TravelerController extends Controller
{
    use BookingTrait;

	/**
	 * Create the travelers who belongs to the booking
	 */
    public function create(Booking $booking)
    {
        if ($this->checkHealth($booking)) {
            if ($this->checkTravelers($booking)) {
                return redirect()->route('site-bookings-edit', $booking->uuid)->with('info', 'All the travelers are already there!');
            }
        	return view('site.travelers.create', compact('booking'));
        }else{
            abort(500, 'Booking is not healthy');
        }
    }

	/**
	 * Create the travelers who belongs to the booking
	 */
    public function store(Booking $booking, Request $request)
    {
        foreach ($request->traveler as $key => $t) {

            $uuid = Uuid::uuid1()->toString();

            $traveler = new Traveler();
            $traveler->uuid = $uuid;
            $traveler->booking_uuid = $booking->uuid;
            $traveler->title = $t['title'];
            $traveler->first_name = $t['first_name'];
            $traveler->last_name = $t['last_name'];
            $traveler->email = $t['email'];
            $traveler->date_of_birth = $t['date_of_birth'];
            $traveler->phone = $t['phone'];

            if ((int)$request->leader === (int)$key) {
                $traveler->leader = true;
                $traveler->address = $request->address;
                $traveler->zipcode = $request->zipcode;
                $traveler->city = $request->city;

                $booking->title = $t['title'];
                $booking->first_name = $t['first_name'];
                $booking->last_name = $t['last_name'];
                $booking->email = $t['email'];
                $booking->phone = $t['phone'];
                $booking->address = $request->address;
                $booking->zipcode = $request->zipcode;
                $booking->city = $request->city;
            }else{
                $traveler->leader = false;
            }

            $traveler->child = checkbox($t['child']);
            $traveler->runner = checkbox($t['runner'] ?? false);

            if (checkbox($t['runner'] ?? false)) {
                $bib = [
                    'distance' => $t['distance'],
                    'price' => $booking->bibs->{$t['distance']}->price
                ];

                $traveler->shirt_size = $t['shirt_size'];
                $traveler->finish_time = $t['finish_time'];
                $traveler->nickname = $t['nickname'];
                $traveler->bibs = $bib;
            }
            $traveler->insurance = array();
            $traveler->subtotal = $this->calculate_subtotal_traveler($booking, $traveler);
            $traveler->total_amount = 0.00;

            $traveler->save();
        }

        $saved = $booking->save();

        if ($saved) {
            // $this->calculate_total($booking);
            return redirect()->route('site-bookings-travelers-select-insurance', $booking)->with('success', 'Travelers have been saved!');
        }else{
            return "Not Saved!";
        }
    }

    public function selectInsurance(Booking $booking)
    {
        return view('site.travelers.select-insurance', compact('booking'));
    }

    public function updateInsurance(Booking $booking, Request $request)
    {
        $master_insurance_array = array(
            'travel' => [
                'quantity' => 0,
                'subtotal' => 0,
            ],
            'cancellation' => [
                'quantity' => 0,
                'subtotal' => 0,
            ],
            'injury' => [
                'quantity' => 0,
                'subtotal' => 0,
            ],
            'total' => [
                'quantity' => 0,
                'amount' => 0,
                'policy_costs' => vat(3.5, 1.21),
            ]
        );

        if(!empty($request->traveler)){
            foreach ($request->traveler as $t_uuid => $insurances) {
                # Fetch the traveler
                $traveler = Traveler::where('uuid', $t_uuid)->firstOrFail();
                $traveler_insurance_price = 0;

                # Iterate the insurances
                foreach ($insurances as $key => $value) {
                    $insurances[$key] = checkbox($value);

                    if (checkbox($value)){
                        # Up the quantity by one
                        $master_insurance_array[$key]['quantity']++;
                        $master_insurance_array['total']['quantity']++;
                        switch (get_first('_', $key)) {
                            case 'travel':
                                $master_insurance_array[$key]['subtotal'] = $master_insurance_array[$key]['subtotal']+get_insurance_price(get_first('_', $key), $booking->arrangement->duration+1);
                                $master_insurance_array['total']['amount'] = $master_insurance_array['total']['amount']+get_insurance_price(get_first('_', $key), $booking->arrangement->duration+1);
                                $traveler_insurance_price = $traveler_insurance_price+get_insurance_price(get_first('_', $key), $booking->arrangement->duration+1);
                                break;
                            
                            default:
                                if (checkbox($request->injury)) {
                                    $master_insurance_array['injury']['quantity']++;
                                    $master_insurance_array['total']['quantity']++;

                                    $master_insurance_array[$key]['subtotal'] = $master_insurance_array[$key]['subtotal']+$this->calculate_insurance_amount($traveler->subtotal, 0.065);
                                    $master_insurance_array['total']['amount'] = $master_insurance_array['total']['amount']+$this->calculate_insurance_amount($traveler->subtotal, 0.065);
                                    $traveler_insurance_price = $traveler_insurance_price+$this->calculate_insurance_amount($traveler->subtotal, 0.065);
                                }else{
                                    $master_insurance_array[$key]['subtotal'] = $master_insurance_array[$key]['subtotal']+$this->calculate_insurance_amount($traveler->subtotal, 0.055);
                                    $master_insurance_array['total']['amount'] = $master_insurance_array['total']['amount']+$this->calculate_insurance_amount($traveler->subtotal, 0.055);
                                    $traveler_insurance_price = $traveler_insurance_price+$this->calculate_insurance_amount($traveler->subtotal, 0.055);
                                }
                                break;
                        }
                    }
                }
                $traveler->insurance = $insurances;
                $traveler->total_amount = price([$traveler->subtotal, $traveler_insurance_price]);

                #Save the travler
                $traveler->save();
            }
        }
        
        $booking->insurance = $master_insurance_array;
        $saved = $booking->save();

        if ($saved) {
            return redirect()->route('site-bookings-edit', $booking->uuid);
        }
    }

    public function edit(Booking $booking, Traveler $traveler)
    {
        $bibs = $booking->bibs;
        return view('site.travelers.edit', compact('booking', 'traveler', 'bibs'));
    }

    public function update(Booking $booking, Request $request, Traveler $traveler)
    {
        $insurance = [
            'travel' => checkbox($request->travel),
            'cancellation' => checkbox($request->cancellation),
        ];

        $traveler->title = $request->title;
        $traveler->first_name = $request->first_name;
        $traveler->last_name = $request->last_name;
        $traveler->email = $request->email;
        $traveler->date_of_birth = $request->date_of_birth;
        $traveler->phone = $request->phone;

        if ($traveler->leader) {
            $traveler->address = $request->address;
            $traveler->zipcode = $request->zipcode;
            $traveler->city = $request->city;

            $booking->title = $request->title;
            $booking->first_name = $request->first_name;
            $booking->last_name = $request->last_name;
            $booking->email = $request->email;
            $booking->phone = $request->phone;
            $booking->address = $request->address;
            $booking->zipcode = $request->zipcode;
            $booking->city = $request->city;
        }

        $traveler->runner = checkbox($request->runner);

        if (checkbox($request->runner)) {
            $bib = [
                'distance' => $request->distance,
                'price' => $booking->bibs->{"$request->distance"}->price
            ];

            $traveler->shirt_size = $request->shirt_size;
            $traveler->finish_time = $request->finish_time;
            $traveler->nickname = $request->nickname;
            $traveler->bibs = $bib;
        }

        $traveler->insurance = $insurance;

        $traveler->subtotal = $this->calculate_subtotal_traveler($booking, $traveler);
        $traveler->total_amount = $this->calculate_traveler($booking, $traveler);
        // dd($traveler->total_amount);
        $saved = $traveler->save();

        if (!is_null($traveler->insurance)) {
            $this->recalculate_insurances($booking);
        }

        if ($saved) {
            return redirect()->route('site-bookings-edit', $booking);
        }else{
            abort(500);
        }
    }
}
