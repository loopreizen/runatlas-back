<?php

namespace App\Http\Controllers\Bhr;

use App\Arrangement;
use App\ArrangementHotel;
use App\Hotel;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ArrangementHotelController extends Controller
{
    public function add($wp, Arrangement $arrangement)
    {
    	# Only add hotels that are not present in the Pivot.
    	foreach ($arrangement->destination->hotels as $hotel) {
    		$hotel_selection[$hotel->uuid] = $hotel->name;
    	}

        foreach ($arrangement->hotels as $hotel) {
            unset($hotel_selection[$hotel->uuid]);
        }

    	return view('bhr.arrangements.hotels.form', compact('arrangement', 'hotel_selection'));
    }

    public function store($wp, Arrangement $arrangement, Request $request)
    {
    	$package = [
            'sold_out' => $request->sold_out === 'on' ? true : false,
            'on_request' => $request->on_request === 'on' ? true : false,
            'price' => $request->price,
            'allotment' => checkbox($request->allotment),
            'allotment_total' => $request->allotment_total,
            'single_room_fee' => $request->single_room_fee,
            'profit' => $request->profit,
            'description' => $request->description,
        ];

        $arrangement->hotels()->attach($request->hotel_uuid, $package);

        return redirect()->route('bhr-arrangements-show', [$wp->uuid, $arrangement->uuid]);
    }

    public function edit($wp, Arrangement $arrangement, Hotel $hotel)
    {
    	# Only add hotels that are present in the Pivot.
        $package = ArrangementHotel::where('arrangement_uuid', $arrangement->uuid)->where('hotel_uuid', $hotel->uuid)->first();
    	return view('bhr.arrangements.hotels.form', compact('arrangement', 'package', 'hotel'));
    }

    public function update($wp, Arrangement $arrangement, Request $request, Hotel $hotel)
    {
        $package = [
            'sold_out' => $request->sold_out === 'on' ? true : false,
            'on_request' => $request->on_request === 'on' ? true : false,
            'price' => $request->price,
            'allotment' => checkbox($request->allotment),
            'allotment_total' => $request->allotment_total,
            'single_room_fee' => $request->single_room_fee,
            'profit' => $request->profit,
            'description' => $request->description,
        ];

        $arrangement->hotels()->updateExistingPivot($hotel->uuid, $package);

        return redirect()->route('bhr-arrangements-show', [$wp->uuid, $arrangement->uuid]);
    }

    public function remove($wp, Arrangement $arrangement, Hotel $hotel)
    {
    	$arrangement->hotels()->detach($hotel->uuid);
        return redirect()->route('bhr-arrangements-show', [$wp->uuid, $arrangement->uuid]);
    }
}
