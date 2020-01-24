<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\SearchAspects\Site\DestinationSearchAspect;
use Illuminate\Http\Request;
use Spatie\Searchable\ModelSearchAspect;
use Spatie\Searchable\Search;

class LiveSearchController extends Controller
{
	/**
	 * Return the result in JSON format
	 * @param Request
	 * @return object
	 */
    public function index(Request $request)
    {
        if (!empty($request->input('q'))) {
            $results = (new Search())
                        ->registerAspect(DestinationSearchAspect::class)
                        ->search($request->input('q'));
            
            return response()->json($results);
        }
    }
}