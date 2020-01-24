<?php 

namespace App\Repositories\Bhr;

use App\Hotel;

class HotelRepository 
{
	protected $hotel;

	public function __construct(Hotel $hotel)
	{
		$this->hotel = $hotel;
	}

	public function all()
	{
		return $this->hotel->all();
	}

}