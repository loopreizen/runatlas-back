<?php 

namespace App\SearchAspects\Bhr;

use App\Hotel;
use Illuminate\Support\Collection;
use Spatie\Searchable\SearchAspect;

class HotelSearchAspect extends SearchAspect
{
	public static $searchType = 'Hotel';

	public function getResults(string $term): Collection
	{
		return Hotel::where('name', 'LIKE', "{$term}%")
			->orWhere('name', 'LIKE', "%{$term}")
			->orWhere('name', 'LIKE', "%{$term}%")
			->get();
	}
}