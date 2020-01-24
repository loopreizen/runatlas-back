<?php

namespace App\Repositories\Site;

use App\Arrangement;

class ArrangementRepository
{
	private $arrangement;

	public function __construct(Arrangement $arrangement)
	{
		$this->arrangement = $arrangement;
	}

	public function all()
	{
		return $this->arrangement->all();
	}
	
	public function get($get)
	{
		return $this->arrangement->get([$get]);
	}

	public function find($uuid)
	{
		return $this->arrangement->find($uuid);
	}

	public function find_by_departure($date)
	{
		return $this->arrangement->where('departure_date', $date)->get();
	}

	public function departure_dates()
	{
		return $this->arrangement->distinct('deprature_date')->orderBy('departure_date');
	}

}