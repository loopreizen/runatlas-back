<?php

namespace App\Http\Controllers\Bhr;

use App\Hotel;
use App\Arrangement;
use App\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Storage;
use App\Repositories\Bhr\WebProfileRepository;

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

    public function dataForGEMSAdminPanel($host = NULL)
    {
        switch ($host) {
            case "loopreizen.be":
                $curr_webprofile_uuid = '7c53982d-724d-5a95-ad22-d167865ed640';
                break;

            case "globalrunning.de":
                $curr_webprofile_uuid = 'e5e9f91a-1a7a-5c9c-ba1d-b09c9de3b8f7';
                break;

            case "globalrunning.com":
                $curr_webprofile_uuid = '697b3570-7189-575c-ae0f-b11c555083a7';
                break;

            default:
                $curr_webprofile_uuid = 'f7d9d379-31e2-542d-bbdb-5c55a9fb57db';
                break;
        }

        $events_collection = [];

        $destinations = Destination::where('webprofile_uuid', $curr_webprofile_uuid)->whereHas('arrangements', function($query){
            $query->online();
        })->orderBy('name')->get();

        //foreach desination
        foreach ($destinations as $destination) {
            $events_collection[$destination->name] = [];

            // Get the available dates that are not overlapping
            $available_dates = Arrangement::with('hotels')->where('destination_uuid', $destination->uuid)
            ->online()->whereNotNull('event_date')->get(['departure_date', 'homecoming_date']);

            // foreach available dates, get the events that take place
            foreach ($available_dates as $range) {

                $begin = cpdate($range->departure_date)->subDays(2);
                $end = cpdate($range->homecoming_date)->addDays(2);

                $max_duration = Arrangement::where('destination_uuid', $destination->uuid)
                    ->whereBetween('event_date', [$begin, $end])
                    ->online()->take(1)->max('duration');

                $events = Arrangement::where('destination_uuid', $destination->uuid)
                    ->whereBetween('event_date', [$begin, $end])
                    ->where('duration', $max_duration)
                    ->online()->get();

                if ($events) {
                // And place them in the collection
                    $events_collection[$destination->name][$range->departure_date."_".$range->homecoming_date] = $events;
                }
            }
        }

        $hotels = Hotel::whereHas('destination', function ($query) use ($curr_webprofile_uuid) {
            $query->where('webprofile_uuid', $curr_webprofile_uuid);
        })->orderBy('name')->get();

        return View::make('bhr.migrations.admin-panel-view', [
            'destinations' => $destinations,
            'events' => $events_collection,
            'hotels' => $hotels,
            'current_wp' => $curr_webprofile_uuid
        ]);

    }

    public function dataForGEMSAdminPanelCSV($host = NULL)
    {
        switch ($host) {
            case "loopreizen.be":
                $curr_webprofile_uuid = '7c53982d-724d-5a95-ad22-d167865ed640';
                break;

            case "globalrunning.de":
                $curr_webprofile_uuid = 'e5e9f91a-1a7a-5c9c-ba1d-b09c9de3b8f7';
                break;

            case "globalrunning.com":
                $curr_webprofile_uuid = '697b3570-7189-575c-ae0f-b11c555083a7';
                break;

            default:
                $curr_webprofile_uuid = 'f7d9d379-31e2-542d-bbdb-5c55a9fb57db';
                break;
        }

        $events_collection = [];

        $destinations = Destination::where('webprofile_uuid', $curr_webprofile_uuid)->whereHas('arrangements', function($query){
            $query->online();
        })->orderBy('name')->get();

        //foreach desination
        foreach ($destinations as $destination) {
            $events_collection[$destination->name] = [];

            // Get the available dates that are not overlapping
            $available_dates = Arrangement::with('hotels')->where('destination_uuid', $destination->uuid)
            ->online()->whereNotNull('event_date')->get(['departure_date', 'homecoming_date']);

            // foreach available dates, get the events that take place
            foreach ($available_dates as $range) {

                $begin = cpdate($range->departure_date)->subDays(2);
                $end = cpdate($range->homecoming_date)->addDays(2);

                $max_duration = Arrangement::where('destination_uuid', $destination->uuid)
                    ->whereBetween('event_date', [$begin, $end])
                    ->online()->take(1)->max('duration');

                $events = Arrangement::where('destination_uuid', $destination->uuid)
                    ->whereBetween('event_date', [$begin, $end])
                    ->where('duration', $max_duration)
                    ->online()->get();

                if ($events) {
                // And place them in the collection
                    $events_collection[$destination->name][$range->departure_date."_".$range->homecoming_date] = $events;
                }
            }
        }

        return View::make('bhr.migrations.admin-panel-csv', [
            'destinations' => $destinations,
            'events' => $events_collection,
        ]);

    }

    public function migrateToNewSystem($host = NULL)
    {
        $curr_webprofile_uuid = "";
        switch ($host) {
            case "loopreizen.be":
                $curr_webprofile_uuid = '7c53982d-724d-5a95-ad22-d167865ed640';
                break;

            case "globalrunning.de":
                $curr_webprofile_uuid = 'e5e9f91a-1a7a-5c9c-ba1d-b09c9de3b8f7';
                break;

            case "globalrunning.com":
                $curr_webprofile_uuid = '697b3570-7189-575c-ae0f-b11c555083a7';
                break;

            default:
                $curr_webprofile_uuid = 'f7d9d379-31e2-542d-bbdb-5c55a9fb57db';
                break;
        }

        // $destinations = Destination::where('webprofile_uuid', 'f7d9d379-31e2-542d-bbdb-5c55a9fb57db')->orderBy('name')->get();
        // $arrangements = Arrangement::where('webprofile_uuid', 'f7d9d379-31e2-542d-bbdb-5c55a9fb57db')->whereNotNull('name')->orderBy('name')->get();

        //Create a collection
        $events_collection = [];

        //create list of destinations
        $destinations = Destination::where('webprofile_uuid', $curr_webprofile_uuid)->whereHas('arrangements', function ($query) {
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

        $hotels = Hotel::whereHas('destination', function($query) use($curr_webprofile_uuid){
            $query->where('webprofile_uuid', $curr_webprofile_uuid);
        })->orderBy('name')->get();
        
        return View::make('bhr.migrations.index', [
            'destinations' => $destinations,
            'events' => $events_collection, 
            'hotels' => $hotels,
            'current_wp' => $curr_webprofile_uuid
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

    public function migrateToNewSystemEvents($host = NULL)
    {
        $curr_webprofile_uuid = "";
        switch($host)
        {
            case "loopreizen.be":
                $curr_webprofile_uuid = '7c53982d-724d-5a95-ad22-d167865ed640';
                break;

            case "globalrunning.de":
                $curr_webprofile_uuid = 'e5e9f91a-1a7a-5c9c-ba1d-b09c9de3b8f7';
                break;

            case "globalrunning.com":
                $curr_webprofile_uuid = '697b3570-7189-575c-ae0f-b11c555083a7';
                break;

            default:
                $curr_webprofile_uuid = 'f7d9d379-31e2-542d-bbdb-5c55a9fb57db'; 
                break;
        }

        //Create a collection
        $events_collection = [];

        //create list of destinations
        $destinations = Destination::where('webprofile_uuid', $curr_webprofile_uuid)->whereHas('arrangements', function($query){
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

        return View::make('bhr.migrations.events', ['events' => collect($events_collection), 'current_wp' => $curr_webprofile_uuid]); 
    }
}
