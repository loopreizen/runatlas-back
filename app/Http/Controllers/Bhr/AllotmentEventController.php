<?php

namespace App\Http\Controllers\Bhr;

use Illuminate\Http\Request;
use App\Models\AllotmentEvent;
use App\Http\Controllers\Controller;

class AllotmentEventController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $allotment_event = AllotmentEvent::all();
        return view('bhr.allotments.events.index', compact('allotment_event'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('bhr.events.allotments.from');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $allotment = new AllotmentEvent();

        $allotment->event_id = $request->event_id;
        $allotment->distance_uuid = $request->distance_uuid;
        $allotment->total = $request->total;
        $allotment->event_date = $request->event_date;
        $allotment->price = $request->price;
        $allotment->profit = $request->profit;
        $allotment->edition = $request->edition;
        $allotment->sold_out = $request->sold_out;
        $allotment->limited = $request->limited;

        $allotment->save();

        return redirect('bhr-events-home')->with('success', 'Allotment has been saved');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(AllotmentEvent $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(AllotmentEvent $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, AllotmentEvent $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(AllotmentEvent $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function restore(AllotmentEvent $id)
    {
        //
    }
}
