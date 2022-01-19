<?php

namespace App\Http\Controllers\Bhr;

use App\Hotel;
use App\Arrangement;
use App\Destination;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Storage;
use App\Repositories\Bhr\WebProfileRepository;
use Illuminate\Support\Collection;

class HomeController extends Controller
{

    public function __construct(WebProfileRepository $webprofiles){
        $this->webprofiles = $webprofiles;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // $des = \App\Destination::first();
        // print $des->getKeyName();
        $webprofiles = $this->webprofiles->fullDomains();
        return view('bhr.home.index', compact('webprofiles'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function show()
    {
    	$json = Storage::disk('lang')->get('nl.json');
        return view('bhr.home.test', compact('json'));
    }

    public function edit(Request $request)
    {
    	// dd(json_decode($request->data));
    	Storage::disk('lang')->put('nl.json', $request->data);

    	return redirect()->route('bhr-test')->with('success', "Aangepast!");
    }

    public function dump()
    {
        $dump = \App\ArrangementDistance::where('concept', false)->where('offline', false)->orderBy('name')->get();
        return view('bhr.home.dump', compact('dump'));
    }

    public function migrateToNewSystem()
    {
        // $destinations = Destination::where('webprofile_uuid', 'f7d9d379-31e2-542d-bbdb-5c55a9fb57db')->orderBy('name')->get();
        // $arrangements = Arrangement::where('webprofile_uuid', 'f7d9d379-31e2-542d-bbdb-5c55a9fb57db')->whereNotNull('name')->orderBy('name')->get();

        //Create a collection
        $events_collection = [];

        //create list of destinations
        $destinations = Destination::where('webprofile_uuid', 'f7d9d379-31e2-542d-bbdb-5c55a9fb57db')->whereHas('arrangements', function ($query) {
            $query->online();
        })->orderBy('name')->get();

        //foreach desination
        foreach ($destinations as $destination) {
            $events_collection[$destination->name] = [];
            // Get the available dates
            $available_dates = Arrangement::with('hotels')
                ->where('destination_uuid', $destination->uuid)->online()->whereNotNull('event_date')->get(['departure_date', 'homecoming_date']);

            // foreach available dates, get the events that take place
            foreach ($available_dates as $range) {
                $events = Arrangement::where('destination_uuid', $destination->uuid)
                ->whereBetween('event_date', [cpdate($range->departure_date)->subDays(2), cpdate($range->homecoming_date)->addDays(2)])->online()->get();
                // And place them in the collection
                if ($events) {
                    $events_collection[$destination->name][$range->departure_date] = $events;
                }
            }
        }

        $hotels = Hotel::whereHas('destination', function($query){
            $query->where('webprofile_uuid', 'f7d9d379-31e2-542d-bbdb-5c55a9fb57db');
        })->orderBy('name')->get();
        
        return View::make('bhr.migrations.index', [
            'destinations' => $destinations,
            'events' => $events_collection, 
            'hotels' => $hotels
        ]);
    }

    public function migrateToNewSystemAllArrangements()
    {
        $arrangements = Arrangement::where('webprofile_uuid', 'f7d9d379-31e2-542d-bbdb-5c55a9fb57db')->has('hotels')->whereNotNull('name')->orderBy('name')->get();
        return View::make('bhr.migrations.all-arrangements', compact("arrangements"));
    }

    public function migrateToNewSystemShowDestinations(Destination $destination)
    {
        return View::make('bhr.migrations.show', compact('destination'));
    }

    public function migrateToNewSystemEvents()
    {
        //Create a collection
        $events_collection = [];

        //create list of destinations
        $destinations = Destination::where('webprofile_uuid', 'f7d9d379-31e2-542d-bbdb-5c55a9fb57db')->whereHas('arrangements', function($query){
            $query->orderBy('departure_date');
        })->get();

        //foreach desination
        foreach($destinations as $destination)
        {
            $events_collection[$destination->name] = [];
            // Get the available dates
            $available_dates = Arrangement::with('hotels')
                ->where('destination_uuid', $destination->uuid)->whereNotNull('event_date')->get(['departure_date', 'homecoming_date']);
            
            // foreach available dates, get the events that take place
            foreach ($available_dates as $range) {
                $events = Arrangement::where('destination_uuid', $destination->uuid)
                    ->whereBetween('event_date', [cpdate($range->departure_date)->subDays(2), cpdate($range->homecoming_date)->addDays(2)])->get();
                // And place them in the collection
                if($events){
                    $events_collection[$destination->name][$range->departure_date] = $events;
                }
            }
        }

        // dd($events_collection);

        // $events = Arrangement::where('webprofile_uuid', 'f7d9d379-31e2-542d-bbdb-5c55a9fb57db')->online()->orderBy('departure_date')->get()->groupBy('departure_date');
        // $events = Destination::where('webprofile_uuid', 'f7d9d379-31e2-542d-bbdb-5c55a9fb57db')->whereHas('arrangements', function($query)
        // {
        //     $query->online()->orderBy('departure_date')->groupBy('departure_date');
        // });

        // $events = Arrangement::with('hotels')
        //     ->where('webprofile_uuid', 'f7d9d379-31e2-542d-bbdb-5c55a9fb57db')
        //     ->whereBetween('event_date', [cpdate('')]);

        return View::make('bhr.migrations.events', ['events' => collect($events_collection)]); 
    }
}
