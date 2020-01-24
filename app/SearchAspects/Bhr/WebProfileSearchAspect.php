<?php 

namespace App\SearchAspects\Bhr;

use App\WebProfile;
use Illuminate\Support\Collection;
use Spatie\Searchable\SearchAspect;

class WebProfileSearchAspect extends SearchAspect
{
	public static $searchType = 'WebProfile';

	public function getResults(string $term): Collection
	{
		return WebProfile::where('name', 'LIKE', "{$term}%")
			->orWhere('name', 'LIKE', "%{$term}")
			->orWhere('name', 'LIKE', "%{$term}%")
			->get();
	}
}