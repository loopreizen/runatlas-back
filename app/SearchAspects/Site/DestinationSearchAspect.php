<?php 

namespace App\SearchAspects\Site;

use App\Destination;
use Illuminate\Support\Collection;
use Spatie\Searchable\SearchAspect;

class DestinationSearchAspect extends SearchAspect
{
	public static $searchType = "destination";

	public function getResults(string $term): Collection
	{
		return Destination::where('name', 'LIKE', "{$term}%")
			->orWhere('name', 'LIKE', "%{$term}")
			->orWhere('name', 'LIKE', "%{$term}%")
			->get();
	}
}