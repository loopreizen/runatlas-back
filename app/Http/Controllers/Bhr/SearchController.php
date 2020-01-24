<?php

namespace App\Http\Controllers\Bhr;

use App\Http\Controllers\Controller;
use App\SearchAspects\Bhr\ArrangementDistanceSearchAspect;
use App\SearchAspects\Bhr\DestinationSearchAspect;
use App\SearchAspects\Bhr\HotelSearchAspect;
use App\SearchAspects\Bhr\WebProfileSearchAspect;
use Illuminate\Http\Request;
use Spatie\Searchable\ModelSearchAspect;
use Spatie\Searchable\Search;

class SearchController extends Controller
{
    public function index(Request $request)
    {
    	if (!empty($request->input('query'))) {
	    	$results = (new Search())
	    	// ->registerAspect(WebProfileSearchAspect::class)
	    	->registerAspect(DestinationSearchAspect::class)
	    	->registerAspect(HotelSearchAspect::class)
	    	->registerAspect(ArrangementDistanceSearchAspect::class)
	    	->search($request->input('query'));
	    	
	    	return response()->json($results);
    	}
    }
}
