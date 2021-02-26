<?php

namespace App;

class BookingCore extends Model
{
	public $incrementing = false;
	protected $primaryKey = 'uuid';

	/**
	 * Relationships
	 */

	public function travelers()
	{
		return $this->hasMany(BookingTraveler::class);
	}

	public function hotel_rooms(){
		//Code here
	}

	#arrangement
	#bibs
	#transports
	#payments
	#insurances
}
