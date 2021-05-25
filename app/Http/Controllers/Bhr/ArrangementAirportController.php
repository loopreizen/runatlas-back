<?php

namespace App\Http\Controllers\Bhr;

use App\Airport;
use App\Arrangement;
use App\ArrangementAirport;
use App\BasSupplier;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ArrangementAirportController extends Controller
{
    public function add($wp, Arrangement $arrangement)
    {
    	# Only add hotels that are not present in the Pivot.
    	foreach ($arrangement->webprofile->airports as $airport) {
    		$airport_selection[$airport->uuid] = $airport->name;
    	}

        foreach ($arrangement->airports as $airport) {
            unset($airport_selection[$airport->uuid]);
        }

        $suppliers = BasSupplier::select('code', 'brand')->get();
        foreach ($suppliers as $sup) {
            $bas_suppliers[$sup->code] = "$sup->code - $sup->brand";
        }

    	return view('bhr.arrangements.airports.form', compact('arrangement', 'airport_selection', 'bas_suppliers'));
    }

    public function store($wp, Arrangement $arrangement, Request $request)
    {

        $package = [
            'organizer' => $request->organizer,
            'bas_supplier' => $request->bas_supplier,
            'departure_flight_number' => $request->departure_flight_number,
            'homecoming_flight_number' => $request->homecoming_flight_number,
            'offline' => $request->offline === 'on' ? true : false,
            'concept' => $request->concept === 'on' ? true : false,
            'sold_out' => $request->sold_out === 'on' ? true : false,
            'transfer_included' => $request->transfer_included === 'on' ? true : false,
            'transfer_optional' => $request->transfer_optional === 'on' ? true : false,
            'price' => $request->price,
            'transfer_price' => $request->transfer_price ?? 0,
            'allotment' => checkbox($request->allotment),
            'allotment_total' => $request->allotment_total,
            'base_haven' => $request->base_haven,
            'foreign_haven' => $request->foreign_haven,
            'departure_from_date' => Carbon::parse($request->departure_from_date)->format('Y-m-d H:i'),
            'departure_till_date' => Carbon::parse($request->departure_till_date)->format('Y-m-d H:i'),
            'homecoming_from_date' => Carbon::parse($request->homecoming_from_date)->format('Y-m-d H:i'),
            'homecoming_till_date' => Carbon::parse($request->homecoming_till_date)->format('Y-m-d H:i'),
            'description' => $request->description
        ];

        $arrangement->airports()->attach($request->airport_uuid, $package);

        return redirect()->route('bhr-arrangements-show', [$wp->uuid, $arrangement->uuid])->with('success', 'Airport has been attached!');
    }

    public function edit($wp, Arrangement $arrangement, Airport $airport)
    {
        $package = ArrangementAirport::where('arrangement_uuid', $arrangement->uuid)->where('airport_uuid', $airport->uuid)->first();
        $suppliers = BasSupplier::select('code', 'brand')->get();
        foreach ($suppliers as $sup) {
            $bas_suppliers[$sup->code] = "$sup->code - $sup->brand";
        }
        return view('bhr.arrangements.airports.form', compact('arrangement', 'package', 'airport', 'bas_suppliers'));
    }

    public function update($wp, Arrangement $arrangement, Request $request, Airport $airport)
    {
        $package = [
            'organizer' => $request->organizer,
            'bas_supplier' => $request->bas_supplier,
            'departure_flight_number' => $request->departure_flight_number,
            'homecoming_flight_number' => $request->homecoming_flight_number,
            'offline' => $request->offline === 'on' ? true : false,
            'concept' => $request->concept === 'on' ? true : false,
            'sold_out' => $request->sold_out === 'on' ? true : false,
            'transfer_included' => $request->transfer_included === 'on' ? true : false,
            'transfer_optional' => $request->transfer_optional === 'on' ? true : false,
            'price' => $request->price,
            'transfer_price' => $request->transfer_price ?? 0,
            'allotment' => checkbox($request->allotment),
            'allotment_total' => $request->allotment_total,
            'base_haven' => $request->base_haven,
            'foreign_haven' => $request->foreign_haven,
            'departure_from_date' => Carbon::parse($request->departure_from_date)->format('Y-m-d H:i'),
            'departure_till_date' => Carbon::parse($request->departure_till_date)->format('Y-m-d H:i'),
            'homecoming_from_date' => Carbon::parse($request->homecoming_from_date)->format('Y-m-d H:i'),
            'homecoming_till_date' => Carbon::parse($request->homecoming_till_date)->format('Y-m-d H:i'),
            'description' => $request->description
        ];

        $arrangement->airports()->updateExistingPivot($airport->uuid, $package);

        return redirect()->route('bhr-arrangements-show', [$wp->uuid, $arrangement->uuid])->with('success', ucfirst(__('airport has been edited successfully')));
    }

    public function remove($wp, Arrangement $arrangement, Airport $airport, $organizer)
    {
        $package = ArrangementAirport::where('arrangement_uuid', $arrangement->uuid)->where('airport_uuid', $airport->uuid)->where('organizer', $organizer)->first();
        $package->delete();
        
        return redirect()->route('bhr-arrangements-show', [$wp->uuid, $arrangement->uuid])->with('info', ucfirst(__('airport has been detached successfully')));
    }
}
