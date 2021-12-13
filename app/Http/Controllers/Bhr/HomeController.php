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
        $destinations = Destination::where('webprofile_uuid', 'f7d9d379-31e2-542d-bbdb-5c55a9fb57db')->orderBy('name')->get();
        $arrangements = Arrangement::where('webprofile_uuid', 'f7d9d379-31e2-542d-bbdb-5c55a9fb57db')->whereNotNull('name')->orderBy('name')->get();
        $hotels = Hotel::whereHas('destination', function($query){
            $query->where('webprofile_uuid', 'f7d9d379-31e2-542d-bbdb-5c55a9fb57db');
        })->orderBy('name')->get();
        
        return View::make('bhr.migrations.index', compact('destinations', 'arrangements', 'hotels'));
    }

    public function migrateToNewSystemShowDestinations(Destination $destination)
    {
        return View::make('bhr.migrations.show', compact('destination'));
    }
}
