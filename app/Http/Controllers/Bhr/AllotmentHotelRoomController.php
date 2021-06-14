<?php

namespace App\Http\Controllers\Bhr;

use App\Hotel;
use App\BasSupplier;
use Illuminate\Http\Request;
use App\Models\AllotmentHotelRoom;
use App\Http\Controllers\Controller;

class AllotmentHotelRoomController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $hotel_room_allotments = AllotmentHotelRoom::all();
        return view('bhr.allotments.hotels.index', compact('hotel_room_allotments'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($wp, Hotel $hotel)
    {
        $suppliers = BasSupplier::select('code', 'brand')->get();
        foreach ($suppliers as $sup) {
            $bas_suppliers[$sup->code] = "$sup->code - $sup->brand";
        }

        return view('bhr.hotels.allotments.form', compact('wp', 'hotel', 'bas_suppliers'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store($wp, hotel $hotel, Request $request)
    {
        $request->validate([
            'till' => 'required|after:from',
        ]);

        $allotment = new AllotmentHotelRoom();

        $allotment->hotel_uuid = $hotel->uuid;
        $allotment->bas_supplier = $request->bas_supplier;
        $allotment->total = $request->total;
        $allotment->from = cpdate($request->from)->format('Y-m-d');
        $allotment->till = cpdate($request->till)->format('Y-m-d');
        $allotment->type = $request->type;
        $allotment->price = $request->price;
        $allotment->profit = $request->profit;
        $allotment->single_room_fee = $request->single_room_fee;
        $allotment->sold_out = checkbox($request->sold_out);
        $allotment->limited = checkbox($request->limited);

        $allotment->save();

        return redirect()->route('bhr-hotels-show', [$wp->uuid, $hotel->uuid])->with('success', 'hotel allotment has been saved');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(AllotmentHotelRoom $hotel_room_allotment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($wp, hotel $hotel, AllotmentHotelRoom $hotel_room_allotment)
    {
        $suppliers = BasSupplier::select('code', 'brand')->get();
        foreach ($suppliers as $sup) {
            $bas_suppliers[$sup->code] = "$sup->code - $sup->brand";
        }

        return view('bhr.hotels.allotments.form', compact('wp', 'hotel', 'bas_suppliers', 'hotel_room_allotment'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update($wp, hotel $hotel, Request $request, AllotmentHotelRoom $hotel_room_allotment)
    {
        $request->validate([
            'till' => 'required|after:from',
        ]);

        $hotel_room_allotment->bas_supplier = $request->bas_supplier;
        $hotel_room_allotment->total = $request->total;
        $hotel_room_allotment->from = cpdate($request->from)->format('Y-m-d');
        $hotel_room_allotment->till = cpdate($request->till)->format('Y-m-d');
        $hotel_room_allotment->type = $request->type;
        $hotel_room_allotment->price = $request->price;
        $hotel_room_allotment->profit = $request->profit;
        $hotel_room_allotment->single_room_fee = $request->single_room_fee;
        $hotel_room_allotment->sold_out = checkbox($request->sold_out);
        $hotel_room_allotment->limited = checkbox($request->limited);

        $hotel_room_allotment->save();

        return redirect()->route('bhr-hotels-show', [$wp->uuid, $hotel->uuid])->with('success', 'hotel allotment has been saved');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function remove($wp, hotel $hotel, Request $request)
    {
        AllotmentHotelRoom::findOrFail($request->hotel_room_allotment_id)->delete();
        return redirect()->route('bhr-hotels-show', [$wp->uuid, $hotel->uuid])->with('info_undo', "Allotment has been deleted. <a href=\"" . route('bhr-hotels-hotel_room_allotments-restore', [$wp->uuid, $hotel->uuid, $request->hotel_room_allotment_id]) . "\">Undo?</a>");
    }

    /**
     * Restore the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function restore($wp, hotel $hotel, $hotel_room_allotment_id)
    {
        AllotmentHotelRoom::withTrashed()->findOrFail($hotel_room_allotment_id)->restore();
        return redirect()->route('bhr-hotels-show', [$wp->uuid, $hotel->uuid])->with('success', "Allotment has been restored");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($wp, hotel $hotel, AllotmentHotelRoom $hotel_room_allotment)
    {

    }
}
