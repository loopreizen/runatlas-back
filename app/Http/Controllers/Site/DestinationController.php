<?php

namespace App\Http\Controllers\Site;

use App\Arrangement;
use App\Destination;
use App\Http\Controllers\Controller;
use App\Repositories\Site\ArrangementRepository;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    public function index()
    {
        $destinations = Destination::where('webprofile_uuid', config('app.uuid'));

        if (!empty(request()->query('c')))
            $destinations = $destinations->whereCountry(request()->query('c'));

        if (!empty(request()->query('s')))
            $destinations = $destinations->orderBy(request()->query('s'));

    	$destinations = $destinations->get();
    	return view('site.destinations.index', compact('destinations'));
    }

    public function show($cn)
    {
    	$destination = Destination::where('cleanname', $cn)->where('webprofile_uuid', config('app.uuid'))->where('concept', false)->first();
        $departure_dates = Arrangement::where('destination_uuid', $destination->uuid)->where('concept', false)->orderBy('departure_date')->get()->groupBy('departure_date');

    	return view('site.destinations.show', compact('destination','departure_dates'));
    }
}
