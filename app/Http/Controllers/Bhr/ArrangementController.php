<?php

namespace App\Http\Controllers\Bhr;

use App\Arrangement;
use App\Destination;
use App\Http\Controllers\Controller;
use App\Http\Traits\Bhr\LibraryTrait;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Ramsey\Uuid\Uuid;

class ArrangementController extends Controller
{
    use LibraryTrait;

    public function index($wp, $d = null)
    {
    	$arrangements = !is_null($d) ? Arrangement::where('destination_uuid', $d->uuid)->get() : Arrangement::where('webprofile_uuid', $wp->uuid)->get() ;
    	return view('bhr.arrangements.index', compact('wp', 'd', 'arrangements'));
    }

    public function show($wp, Arrangement $arrangement)
    {
    	return view('bhr.arrangements.show', compact('wp', 'arrangement'));
    }

    public function create($wp, $d = null)
    {
    	$destinations = Destination::where('webprofile_uuid', $wp->uuid)->orderBy('name')->get(['uuid', 'name']);
        foreach ($destinations as $des) {
            $des_selection[$des->uuid] = $des->name;
        }
    	return view('bhr.arrangements.form', compact('wp', 'd', 'des_selection'));
    }

    public function store($wp, Request $request)
    {
        # Create arrangement
        $arrangement = new Arrangement();

        $arrangement->uuid = Uuid::uuid1()->toString();
        $arrangement->webprofile_uuid = $wp->uuid;
        $arrangement->destination_uuid = $request->destination_uuid;
        $arrangement->library_uuid = null;
        $arrangement->type = 'budget'; #$request->type;
        $arrangement->departure_date = $request->departure_date;
        $arrangement->homecoming_date = $request->homecoming_date;
        $arrangement->bookable_from_date = $request->bookable_from_date;
        $arrangement->bookable_till_date = $request->bookable_till_date;
        $arrangement->duration = Carbon::parse($request->departure_date)->diffInDays($request->homecoming_date);
        $arrangement->concept = checkbox($request->concept);
        $arrangement->offline = checkbox($request->offline);
        $arrangement->sold_out = checkbox($request->sold_out);

        $saved = $arrangement->save();

        # Create libray
        if ($saved) {
            if($lib = $this->createLibrary(Arrangement::class, $arrangement->type, $arrangement->uuid)){
                $arrangement->library_uuid = $lib;
                $arrangement->save();
            }
        }

        # Redirect back to view
        return redirect()->route('bhr-arrangements-home', [$wp->uuid, 'd' => $request->destination_uuid])->with('success', ucfirst(__('arrangement saved').'!'));
    }

    public function edit($wp, Arrangement $arrangement)
    {
        $d = $arrangement->destination;
        $destinations = Destination::where('webprofile_uuid', $wp->uuid)->orderBy('name')->get(['uuid', 'name']);
        foreach ($destinations as $des) {
            $des_selection[$des->uuid] = $des->name;
        }

        $selection[] = 'Select an image..';
        foreach ($arrangement->files as $file) {
            $selection[$file->path] = $file->description;
        }
        return view('bhr.arrangements.form', compact('wp', 'des_selection', 'arrangement', 'selection', 'd'));
    }

    public function update($wp, Request $request, Arrangement $arrangement)
    {
        $arrangement->destination_uuid = $request->destination_uuid;
        $arrangement->type = 'budget'; #$request->type;
        $arrangement->departure_date = $request->departure_date;
        $arrangement->homecoming_date = $request->homecoming_date;
        $arrangement->bookable_from_date = $request->bookable_from_date;
        $arrangement->bookable_till_date = $request->bookable_till_date;
        $arrangement->duration = Carbon::parse($request->departure_date)->diffInDays($request->homecoming_date);
        $arrangement->concept = checkbox($request->concept);
        $arrangement->offline = checkbox($request->offline);
        $arrangement->sold_out = checkbox($request->sold_out);
        $arrangement->images = $request->images;

        $saved = $arrangement->save();

        # Create libray
        if ($saved && is_null($arrangement->library_uuid)){
            if($lib = $this->createLibrary(Arrangement::class, $arrangement->type, $arrangement->uuid)){
                $arrangement->library_uuid = $lib;
                $arrangement->save();
            }
        }

        # Redirect back to view
        return redirect()->route('bhr-arrangements-show', [$wp->uuid, $arrangement->uuid])->with('success', ucfirst(__('arrangement saved').'!'));
    }

    /**
     * "Delete" the record
     */
    public function destroy($wp, Arrangement $arrangement)
    {
        $arrangement->delete();
        return redirect()->route('bhr-arrangements-show', [$wp->uuid, $arrangement->uuid])->with('info', ucfirst(__('arrangement deleted'). '!'));
    }

    /**
     * Create the day by day description for the arrangement.
     */
    public function daybyday($wp, Arrangement $arrangement)
    {
        $date_range = Carbon::parse($arrangement->departure_date)->toPeriod($arrangement->homecoming_date);
        return view('bhr.arrangements.daybyday', compact('wp', 'arrangement', 'date_range'));
    }

    /**
     * Save the day by day description for the arrangement.
     */
    public function save_daybyday($wp, Request $request, Arrangement $arrangement)
    {
        $arrangement->day_by_day = $request->day_by_day;
        $arrangement->save();

        return redirect()->route('bhr-arrangements-show', [$wp->uuid, $arrangement->uuid])->with('success', ucfirst(__('day by day has been saved').'!'));
    }
}
