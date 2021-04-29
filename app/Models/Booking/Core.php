<?php

namespace App\Models\Booking;

use App\Model;
use App\Models\Booking\Payment;
use App\Arrangement;
use App\Models\Booking\Bib;
use Laravel\Scout\Searchable;
use App\Models\Booking\Traveler;
use App\Models\Booking\HotelRoom;
use App\Models\Booking\Transport;


class Core extends Model
{
	use Searchable;

	public $asYouType = true;

	protected $table = 'booking_cores';
	public $incrementing = false;
	protected $primaryKey = 'uuid';

	/**
	 * Relationships
	 */

	public function arrangement()
	{
		return $this->belongsTo(Arrangement::class);
	}

	public function travelers()
	{
		return $this->hasMany(Traveler::class, 'booking_core_uuid');
	}

	public function hotel_rooms()
	{
		return $this->hasMany(HotelRoom::class, 'booking_core_uuid');
	}

	public function transports()
	{
		return $this->hasMany(Transport::class, 'booking_core_uuid');
	}

	public function bibs() 
	{
		return $this->hasMany(Bib::class, 'booking_core_uuid');
	}

	public function toSearchableArray()
    {
        $array = $this->toArray();

        return $array;
    } 

	public function payments()
	{
		return $this->hasMany(Payment::class, 'booking_core_uuid');
	}
}
