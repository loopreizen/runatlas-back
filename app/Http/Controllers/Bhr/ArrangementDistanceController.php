<?php

namespace App\Http\Controllers\Bhr;

use App\Arrangement;
use App\ArrangementDistance;
use App\Distance;
use App\Http\Controllers\Controller;
use App\Http\Traits\Bhr\FormatGeo;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArrangementDistanceController extends Controller
{
    use FormatGeo;

    public function add($wp, Arrangement $arrangement)
    {
    	# Only add distances that are not present in the Pivot
    	foreach ($arrangement->webprofile->distances as $distance) {
    		$distance_selection[$distance->uuid] = $distance->name;
    	}

    	foreach ($arrangement->distances as $distance) {
    		unset($distance_selection[$distance->uuid]);
    	}

    	return view('bhr.arrangements.distances.form', compact('arrangement', 'distance_selection'));
    }

    public function store($wp, Arrangement $arrangement, Request $request)
    {
        /* Creating the URL slug */
        $distance = Distance::find($request->distance_uuid)->cleanname;
        $destination_name = $arrangement->destination->name;
        $url_slug = Str::slug($destination_name.' '.$distance);

    	$package = [
    		'name' => $request->name,
    		'cleanname' => Str::slug($request->name),
            'url_slug' => $url_slug,
            'offline' => checkbox($request->offline),
            'concept' => checkbox($request->concept),
            'sold_out' => checkbox($request->sold_out),
            'allotment' => checkbox($request->allotment),
            'spotlight' => checkbox($request->spotlight),
    		'price' => (double)$request->price,
    		'event_date' => Carbon::parse($request->event_date." ".$request->event_time),
            'time_limit' => Carbon::parse($request->time_limit),
    		'deadline' => $request->deadline,
    		'intro' => $request->intro,
            'description' => $request->description,
    		'including' => $request->including,
    		'excluding' => $request->excluding,
    		'pasta' => $request->pasta,
    		'expo' => $request->expo,
    		'course' => $request->course,
            'weather' => $request->weather,
            'event_memory' => $request->event_memory,
            'geo_expo' => $this->formatGeo($request->expo_address),
            'geo_start' => $this->formatGeo($request->start_address),
            'geo_finish' => $this->formatGeo($request->finish_address),
    	];

        $arrangement->distances()->attach($request->distance_uuid, $package);
        return redirect()->route('bhr-arrangements-show', [$wp->uuid, $arrangement->uuid])->with('success', ucfirst(__('distance has been successfuly attached')));

    }

    public function edit($wp, Arrangement $arrangement, Distance $distance)
    {
        $package = ArrangementDistance::where('arrangement_uuid', $arrangement->uuid)->where('distance_uuid', $distance->uuid)->first();
    	return view('bhr.arrangements.distances.form', compact('arrangement', 'package', 'distance'));
    }

    public function update($wp, Arrangement $arrangement, Request $request, Distance $distance)
    {
        /* Creating the URL slug */
        $destination_name = $arrangement->destination->name;
        $url_slug = Str::slug($destination_name.' '.$distance->cleanname);

        $package = [
            'name' => $request->name,
            'cleanname' => Str::slug($request->name),
            'url_slug' => $url_slug,
            'offline' => checkbox($request->offline),
            'concept' => checkbox($request->concept),
            'sold_out' => checkbox($request->sold_out),
            'allotment' => checkbox($request->allotment),
            'spotlight' => checkbox($request->spotlight),
            'price' => (double)$request->price,
            'event_date' => Carbon::parse($request->event_date." ".$request->event_time),
            'time_limit' => Carbon::parse($request->time_limit),
            'deadline' => $request->deadline,
            'intro' => $request->intro,
            'description' => $request->description,
            'including' => $request->including,
            'excluding' => $request->excluding,
            'pasta' => $request->pasta,
            'expo' => $request->expo,
            'course' => $request->course,
            'weather' => $request->weather,
            'event_memory' => $request->event_memory,
            'geo_expo' => $this->formatGeo($request->expo_address),
            'geo_start' => $this->formatGeo($request->start_address),
            'geo_finish' => $this->formatGeo($request->finish_address),
        ];

        $arrangement->distances()->updateExistingPivot($distance->uuid, $package);
        return redirect()->route('bhr-arrangements-show', [$wp->uuid, $arrangement->uuid])->with('success', ucfirst(__('distance has been successfuly updated')));
    }

    public function remove($wp, Arrangement $arrangement, Distance $distance)
    {
        $arrangement->distances()->detach($distance->uuid);
        return redirect()->route('bhr-arrangements-show', [$wp->uuid, $arrangement->uuid])->with('info', ucfirst(__('distance has been successfuly detached')));
    }
}
