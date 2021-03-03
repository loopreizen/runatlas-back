<?php

namespace App\Models\Booking;

use App\Model;
use App\Models\Booking\Traveler;
use App\Models\Booking\HotelRoom;
use App\Models\Booking\Transport;
use App\Models\Booking\Bibs;

class Core extends Model
{
	protected $table = 'booking_cores';
	public $incrementing = false;
	protected $primaryKey = 'uuid';

	/**
	 * Relationships
	 */

	public function travelers()
	{
		return $this->hasMany(Traveler::class, 'uuid');
	}

	public function hotel_rooms()
	{
		return $this->hasMany(HotelRoom::class, 'id');
	}

	public function transports()
	{
		return $this->hasMany(Transport::class, 'id');
	}

	public function bibs() 
	{
		return $this->hasMany(Bibs::class, 'id');
	}

	#arrangement
	#bibs
	#transports
	#payments
	#insurances
}
