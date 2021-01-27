<?php

namespace App\Http\Controllers\Bhr;

use App\Distance;
use App\Http\Controllers\Controller;
use App\Repositories\Bhr\WebProfileRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Ramsey\Uuid\Uuid;

class DistanceController extends Controller
{
    public function index($wp)
    {
    	$distances = Distance::where('webprofile_uuid', $wp->uuid)->orderBy('created_at')->get();
    	return view('bhr.distances.index', compact('wp','distances'));
    }

    public function show($wp, Distance $distance)
    {
    	return view('bhr.distances.show', compact('wp', 'distance'));
    }

    public function create($wp)
    {
    	return view('bhr.distances.form', compact('wp'));
    }

    public function store($wp, Request $request)
    {
        $this->validate($request, [
            "name" => "required",
            "length" => 'required|numeric',
        ]);

    	$dis = new Distance();

		$dis->uuid = Uuid::uuid1()->toString();
		$dis->webprofile_uuid = $wp->uuid;
    	$dis->name = $request->name;
    	$dis->cleanname = Str::slug($request->name);
        $dis->concept = $request->concept === 'on' ? true : false ;
        $dis->offline = $request->offline === 'on' ? true : false ;
        $dis->short_code = $request->short_code;
    	$dis->length = $request->length;

    	$saved = $dis->save();

    	if ($saved) {
    		return redirect()->route('bhr-distances-home', $wp->uuid)->with('success', ucfirst(__('distance saved')));
    	}
    }

    public function edit($wp, Distance $distance)
    {
    	return view('bhr.distances.form', compact('wp', 'distance'));
    }

    public function update($wp, Request $request, Distance $distance)
    {
        $this->validate($request, [
            "name" => "required",
            "length" => 'required|numeric',
        ]);

		$distance->webprofile_uuid = $wp->uuid;
    	$distance->name = $request->name;
    	$distance->cleanname = Str::slug($request->name);
        $distance->concept = $request->concept === 'on' ? true : false ;
		$distance->offline = $request->offline === 'on' ? true : false ;
        $distance->length = $request->length;
        $distance->short_code = $request->short_code;

    	$saved = $distance->save();

    	if ($saved) {
    		return redirect()->route('bhr-distances-home', $wp->uuid)->with('success', ucfirst(__('distance saved')));
    	}
    }

    public function destroy(Distance $distance)
    {
    	
    }
}
