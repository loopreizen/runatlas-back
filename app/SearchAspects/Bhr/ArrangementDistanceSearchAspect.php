<?php 

namespace App\SearchAspects\Bhr;

use App\ArrangementDistance;
use Illuminate\Support\Collection;
use Spatie\Searchable\SearchAspect;

class ArrangementDistanceSearchAspect extends SearchAspect
{
	public static $searchType = 'Arrangement Distance Event';

	public function getResults(string $term): Collection
	{
		return ArrangementDistance::with('arrangement')->where('name', 'LIKE', "{$term}%")
			->orWhere('name', 'LIKE', "%{$term}")
			->orWhere('name', 'LIKE', "%{$term}%")
			->orWhere('url_slug', 'LIKE', "{$term}%")
			->orWhere('url_slug', 'LIKE', "%{$term}")
			->orWhere('url_slug', 'LIKE', "%{$term}%")
			->get();
	}
}