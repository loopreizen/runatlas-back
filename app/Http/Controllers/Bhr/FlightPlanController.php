<?php

namespace App\Http\Controllers\Bhr;

use App\Http\Controllers\Controller;
use App\Models\Flight;
use App\Models\FlightPlan;
use Illuminate\Http\Request;

class FlightPlanController extends Controller
{
    public function index()
    {
        $flight_plans = FlightPlan::all();
        return view('bhr.flight-plans.index', compact('flight_plans'));
    }

    public function show(FlightPlan $flightPlan)
    {
        return "FlightPlan - show";
    }

    public function create()
    {
        return view();
    }

    public function store(Request $request)
    {
        
    }

    public function edit(FlightPlan $flightPlan)
    {
        return "Flight Plan - edit";
    }

    public function update(Request $request, FlightPlan $flightPlan)
    {
        
    }

    public function remove(Request $request)
    {
        FlightPlan::findOrFail($request->flight_plan_id)->delete();
        return redirect()->route('bhr-flight_plans-home')->with('info_undo', "Flight plan has been deleted. <a href=\"" . route('bhr-flight_plans-restore', [$request->flight_plan_id]) . "\">Undo?</a>");
    }

    public function restore($wp, FlightPlan $flightPlan)
    {
        FlightPlan::withTrashed()->findOrFail($flightPlan->id)->restore();
        return redirect()->route('bhr-flight_plans-home', [$wp->uuid, $flightPlan->id])->with('success', "Flight plan has been restored");

    }

    public function destroy(Request $request)
    {
        return null;
    }
}
