<?php

namespace App\Http\Controllers\Bhr;

use App\Distance;
use App\BasSupplier;
use App\Models\Event;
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
        $event_allotments = AllotmentEvent::all();
        return view('bhr.allotments.events.index', compact('event_allotments'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($wp, Event $event)
    {
        $distances = Distance::where('webprofile_uuid', $wp->uuid)->where('concept', false)->orderBy('length', 'DESC')->get(['uuid','name']);
        $suppliers = BasSupplier::select('code', 'brand')->get();
        foreach ($suppliers as $sup) {
            $bas_suppliers[$sup->code] = "$sup->code - $sup->brand";
        }

        foreach ($distances as $dis) {
            $dis_selection[$dis->uuid] = $dis->name;
        }

        return view('bhr.events.allotments.form', compact('wp', 'event', 'dis_selection', 'bas_suppliers'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store($wp, Event $event, Request $request)
    {
        $allotment = new AllotmentEvent();

        $allotment->event_id = $event->id;
        $allotment->distance_uuid = $request->distance_uuid;
        $allotment->bas_supplier = $request->bas_supplier;
        $allotment->total = $request->total;
        $allotment->event_date = cpdate($request->event_date)->format('Y-m-d');
        $allotment->price = $request->price;
        $allotment->profit = $request->profit;
        $allotment->edition = $request->edition;
        $allotment->sold_out = checkbox($request->sold_out);
        $allotment->limited = checkbox($request->limited);

        $allotment->save();

        return redirect()->route('bhr-events-show', [$wp->uuid, $event->id])->with('success', 'Event allotment has been saved');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(AllotmentEvent $event_allotment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($wp, Event $event, AllotmentEvent $event_allotment)
    {
        $distances = Distance::where('webprofile_uuid', $wp->uuid)->where('concept', false)->orderBy('length', 'DESC')->get(['uuid', 'name']);
        $suppliers = BasSupplier::select('code', 'brand')->get();
        foreach ($suppliers as $sup) {
            $bas_suppliers[$sup->code] = "$sup->code - $sup->brand";
        }

        foreach ($distances as $dis) {
            $dis_selection[$dis->uuid] = $dis->name;
        }
        return view('bhr.events.allotments.form', compact('wp', 'event', 'dis_selection', 'bas_suppliers', 'event_allotment'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update($wp, Event $event, Request $request, AllotmentEvent $event_allotment)
    {
        $event_allotment->distance_uuid = $request->distance_uuid;
        $event_allotment->bas_supplier = $request->bas_supplier;
        $event_allotment->total = $request->total;
        $event_allotment->event_date = cpdate($request->event_date)->format('Y-m-d');
        $event_allotment->price = $request->price;
        $event_allotment->profit = $request->profit;
        $event_allotment->edition = $request->edition;
        $event_allotment->sold_out = checkbox($request->sold_out);
        $event_allotment->limited = checkbox($request->limited);

        $event_allotment->save();

        return redirect()->route('bhr-events-show', [$wp->uuid, $event->id])->with('success', 'Event allotment has been saved');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function remove($wp, Event $event, Request $request)
    {
        AllotmentEvent::findOrFail($request->event_allotment_id)->delete();
        return redirect()->route('bhr-events-show', [$wp->uuid, $event->id])->with('info_undo', "Allotment has been deleted. <a href=\"".route('bhr-events-event_allotments-restore', [$wp->uuid, $event->id, $request->event_allotment_id])."\">Undo?</a>");
    }

    /**
     * Restore the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function restore($wp, Event $event, $event_allotment_id)
    {
        AllotmentEvent::withTrashed()->findOrFail($event_allotment_id)->restore();
        return redirect()->route('bhr-events-show', [$wp->uuid, $event->id])->with('success', "Allotment has been restored");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($wp, Event $event, AllotmentEvent $event_allotment){

    }
}
