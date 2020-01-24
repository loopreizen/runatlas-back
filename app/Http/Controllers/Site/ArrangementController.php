<?php

namespace App\Http\Controllers\Site;

use App\Arrangement;
use App\ArrangementDistance;
use App\Destination;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ArrangementController extends Controller
{
    
    public function index()
    {
    	$arrangements = Arrangement::orderBy('type')->get();

    	$deluxe = Arrangement::where('type', 'deluxe')->get();
    	$budget = Arrangement::where('type', 'budget')->get();
    	$comfort = Arrangement::where('type', 'comfort')->get();

    	return view('site.arrangements.index', compact('arrangements', 'budget', 'deluxe', 'comfort'));
    }

    public function show($des, $d_date, $type)
    {
        $d_uuid = Destination::where('cleanname', $des)->first(['uuid'])->uuid;

        $arrangement = Arrangement::with('distances')->with('hotels')->with('airports')->with('destination')
                                    ->where('destination_uuid', $d_uuid)
                                    ->where('departure_date', Carbon::parse($d_date)->format('Y-m-d'))
                                    ->where('type', $type)
                                    ->first();

        $lowest_bib = ArrangementDistance::where('arrangement_uuid', $arrangement->uuid)->sellable()->whereNotNull('price')->min('price');
        $cheapest_price = price([$arrangement->distances()->cheapest(), $arrangement->hotels()->cheapest()]);
        
    	return view('site.arrangements.show', compact('arrangement', 'cheapest_price'));
    }
}
