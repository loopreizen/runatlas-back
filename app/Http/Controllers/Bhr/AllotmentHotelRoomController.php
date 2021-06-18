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
        $allotment_hotel_rooms = AllotmentHotelRoom::all();
        return view('bhr.allotments.hotels.index', compact('allotment_hotel_rooms'));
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
    public function show(AllotmentHotelRoom $allotment_hotel_room)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($wp, hotel $hotel, AllotmentHotelRoom $allotment_hotel_room)
    {
        $suppliers = BasSupplier::select('code', 'brand')->get();
        foreach ($suppliers as $sup) {
            $bas_suppliers[$sup->code] = "$sup->code - $sup->brand";
        }

        return view('bhr.hotels.allotments.form', compact('wp', 'hotel', 'bas_suppliers', 'allotment_hotel_room'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update($wp, hotel $hotel, Request $request, AllotmentHotelRoom $allotment_hotel_room)
    {
        $request->validate([
            'till' => 'required|after:from',
        ]);

        $allotment_hotel_room->bas_supplier = $request->bas_supplier;
        $allotment_hotel_room->total = $request->total;
        $allotment_hotel_room->from = cpdate($request->from)->format('Y-m-d');
        $allotment_hotel_room->till = cpdate($request->till)->format('Y-m-d');
        $allotment_hotel_room->type = $request->type;
        $allotment_hotel_room->price = $request->price;
        $allotment_hotel_room->profit = $request->profit;
        $allotment_hotel_room->single_room_fee = $request->single_room_fee;
        $allotment_hotel_room->sold_out = checkbox($request->sold_out);
        $allotment_hotel_room->limited = checkbox($request->limited);

        $allotment_hotel_room->save();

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
        AllotmentHotelRoom::findOrFail($request->allotment_hotel_room_id)->delete();
        return redirect()->route('bhr-hotels-show', [$wp->uuid, $hotel->uuid])->with('info_undo', "Allotment has been deleted. <a href=\"" . route('bhr-hotels-allotment_hotel_rooms-restore', [$wp->uuid, $hotel->uuid, $request->allotment_hotel_room_id]) . "\">Undo?</a>");
    }

    /**
     * Restore the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function restore($wp, hotel $hotel, $allotment_hotel_room_id)
    {
        AllotmentHotelRoom::withTrashed()->findOrFail($allotment_hotel_room_id)->restore();
        return redirect()->route('bhr-hotels-show', [$wp->uuid, $hotel->uuid])->with('success', "Allotment has been restored");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($wp, hotel $hotel, AllotmentHotelRoom $allotment_hotel_room)
    {

    }
}
