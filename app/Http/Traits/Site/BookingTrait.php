<?php 

namespace App\Http\Traits\Site;

use App\Booking;
use App\Traveler;
use Ramsey\Uuid\Uuid;

trait BookingTrait
{
	public function checkHealth(Booking $booking)
	{
		if (!session()->has('booking_uuid')) {
			return false;
		}

		if ($booking->uuid === session('booking_uuid')) {
			return true;
		}
		
		return false;
	}

	public function checkTravelers(Booking $booking)
	{	
		return ($booking->traveler_count == $booking->travelers->count());
	}

	public function calculate_insurance_amount($price, $percentage)
	{
		if (is_array($price)) {
			$total = 0;
			foreach ($price as $p) {
				$total = $total+$p;
			}
			$price = $total;
		}
		# Calculate the insurance for cancellation insurance
		return number_format(round(floatval($price*$percentage)*1.21, 2), 2);
	}

	/**
	 * Function for calculating insurances and saving them respectively
	 * @param Booking $booking - Instance of booking
	 * @return boolean
	 */
	public function calculate_insurances_traveler(Traveler $traveler)
	{
		
	}

	public function recalculate_insurances(Booking $booking)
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

        foreach ($booking->travelers as $traveler) {
        	if (is_null($traveler->insurance))
        		continue;

            # Iterate the insurances
            foreach ($traveler->insurance as $type => $value) {

                if ($value){
                    # Up the quantity by one
                    $master_insurance_array[$type]['quantity']++;
                    $master_insurance_array['total']['quantity']++;
                    switch ($type) {
                        case 'travel':
                            $master_insurance_array[$type]['subtotal'] = $master_insurance_array[$type]['subtotal']+get_insurance_price($type, $booking->arrangement->duration+1);
                            $master_insurance_array['total']['amount'] = $master_insurance_array['total']['amount']+get_insurance_price($type, $booking->arrangement->duration+1);
                            break;
                        
                        default:
                            if ($booking->insurance->injury->quantity > 0) {
                                $master_insurance_array['injury']['quantity']++;
                                $master_insurance_array['total']['quantity']++;

                                $master_insurance_array[$type]['subtotal'] = $master_insurance_array[$type]['subtotal']+$this->calculate_insurance_amount($traveler->subtotal, 0.065);
                                $master_insurance_array['total']['amount'] = $master_insurance_array['total']['amount']+$this->calculate_insurance_amount($traveler->subtotal, 0.065);
                            }else{
                                $master_insurance_array[$type]['subtotal'] = $master_insurance_array[$type]['subtotal']+$this->calculate_insurance_amount($traveler->subtotal, 0.055);
                                $master_insurance_array['total']['amount'] = $master_insurance_array['total']['amount']+$this->calculate_insurance_amount($traveler->subtotal, 0.055);
                            }
                            break;
                    }
                }
            }
        }

        $booking->insurance = $master_insurance_array;
        return $booking->save();
	}

	/**
	 * Calculate the total of the booking, and save it to the database.
	 * @param $booking Instance Booking
	 * @return void
	 */
	public function calculate_total(Booking $booking)
	{
		# First check how many travelers are going to travel with us.
		# This is important for the Hotel.

		# Travelers
		// dd($booking->travelers);
		// foreach ($booking->travelers as $traveler) {
		// 	$this->calculate_traveler($booking, $traveler);
		// }

		# Bib numbers
		// dd($booking->bibs);

		# Hotel
		// dd($booking->hotel_package);

		# Airport (optional)
		// dd($booking->airport);

		# Insurances (optional)
		// dd($booking->insurance);

		$total = array();

		foreach ($booking->travelers as $traveler) {
			$total[] = $traveler->total_amount;
		}

		if ($booking->insurance->total->quantity > 0) {
			$total[] = $booking->insurance->total->policy_costs;
		}

		$booking->total = price($total);
		$booking->save();
	}

	/**
	 * Calculate the subtotal of the traveler, and save it to the database.
	 * The subtotal be create form the hotel, bib, airport and extra's.
	 * This will be done in favor of calculating the insurances later on.
	 * @param $booking Instance Booking
	 * @param $traveler Instance Traveler
	 */
	public function calculate_subtotal_traveler(Booking $booking, $traveler)
	{
		$hotel_sub_total = array();
		$hotel_sub_total[] = $booking->hotel_package->price;
		$prices[] = price($hotel_sub_total);

		if (!empty($booking->airport_package))
			$prices[] = $booking->airport_package->price;
			$prices[] = $booking->transfer ? $booking->transfer_price/$booking->traveler_count : 0 ; 
		if ($traveler->runner)
			$prices[] = $traveler->bibs->price;

		return (double)price($prices);
	}

	/**
	 * Calculate the total of the traveler, and save it to the database.
	 * @param Booking $booking 
	 * @param Traveler $traveler 
	 * @param boolean $single 
	 */
	public function calculate_traveler(Booking $booking, Traveler $traveler, $single = false)
	{
		# First, check if the traveler is a runner
		# This is important for the insurances.

		$traveler_subtotal = $this->calculate_subtotal_traveler($booking, $traveler);

		$insurance_sub_total = array();
		if ($traveler->insurance->travel) {
			$insurance_sub_total[] = get_insurance_price('travel', $booking->arrangement->duration+1);
		}
		if ($traveler->insurance->cancellation) {
			if ($booking->insurance->injury->quantity > 0) {
				$insurance_sub_total[] = $this->calculate_insurance_amount($traveler_subtotal, 0.065);
			}else{
				$insurance_sub_total[] = $this->calculate_insurance_amount($traveler_subtotal, 0.055);
			}
		}

		return (float)price([$traveler_subtotal, price($insurance_sub_total)]);
		// $traveler->save();
	}
}