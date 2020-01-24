<?php

namespace App\Http\Controllers\Site;

use App\ArrangementDistance;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ArrangementDistanceController extends Controller
{
    public function index()
    {
    	return 'Hallo';
    }

    public function show($slug)
    {
    	$package = ArrangementDistance::with('distance')->where('url_slug', $slug)->firstOrFail();
        $cheapest_price = price([$package->price, $package->arrangement->hotels()->cheapest()]);
    	
    	return view('site.arrangement-distances.show', compact('package','cheapest_price'));
    }
}
