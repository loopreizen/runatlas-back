<?php 

namespace App\Repositories\Site;

use App\Destination;

class DestinationRepository
{
	protected $destination;

	public function __construct(Destination $destination)
	{
		$this->destination = $destination;
	}

	public function all()
	{
		return $this->destination->all();
	}

	public function list()
	{
		return $this->destination->orderBy('name')->get();
	}

	public function get($get)
	{
		return $this->destination->get([$get]);
	}

	public function find($uuid)
	{
		return $this->destination->find($uuid);
	}

	public function findByCleanname($cleanname)
	{
		return $this->destination->where('cleanname', $cleanname)->get();
	}

	public function countries()
	{
		return $this->destination->distinct('country')->whereNotNull('country')->orderBy('country')->get(['country', 'country_isocode']);
	}

	public function countDestinationsInCountry($country)
	{
		return $this->destination->where('country', $country)->count();
	}

}