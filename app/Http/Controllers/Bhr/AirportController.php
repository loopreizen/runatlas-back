<?php

namespace App\Http\Controllers\Bhr;

use App\Airport;
use App\Http\Controllers\Controller;
use App\Http\Traits\Bhr\FormatGeo;
use App\Repositories\Bhr\WebProfileRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Ramsey\Uuid\Uuid;

class AirportController extends Controller
{
    use FormatGeo;

    public function index($wp)
    {
    	$airports = Airport::where('webprofile_uuid', $wp->uuid)->orderBy('created_at')->get();
    	return view('bhr.airports.index', compact('wp','airports'));
    }

    public function show($wp, Airport $airport)
    {
    	return view('bhr.airports.show', compact('wp', 'airport'));
    }

    public function create($wp)
    {
    	return view('bhr.airports.form', compact('wp'));
    }

    public function store($wp, Request $request)
    {
    	$a = new Airport();

		$a->uuid = Uuid::uuid1()->toString();
		$a->webprofile_uuid = $wp->uuid;
    	$a->name = $request->name;
    	$a->cleanname = Str::slug($request->name);
    	$a->geo = $this->formatGeo(urlencode($request->address));
        $a->concept = $request->concept === 'on' ? true : false ;
		$a->offline = $request->offline === 'on' ? true : false ;
    	$a->description = $request->description;

    	$saved = $a->save();

    	if ($saved) {
    		return redirect()->route('bhr-airports-home', $wp->uuid)->with('success', ucfirst(__('airport saved')));
    	}
    }

    public function edit($wp, Airport $airport)
    {
    	return view('bhr.airports.form', compact('wp', 'airport'));
    }

    public function update($wp, Request $request, Airport $airport)
    {
		$airport->webprofile_uuid = $wp->uuid;
    	$airport->name = $request->name;
    	$airport->cleanname = Str::slug($request->name);
    	$airport->geo = $this->formatGeo(urlencode($request->address));
        $airport->concept = $request->concept === 'on' ? true : false ;
		$airport->offline = $request->offline === 'on' ? true : false ;
    	$airport->description = $request->description;

    	$saved = $airport->save();

    	if ($saved) {
    		return redirect()->route('bhr-airports-home', $wp->uuid)->with('success', ucfirst(__('airport saved')));
    	}
    }

    public function destroy(Airport $airport)
    {
    	
    }
}
