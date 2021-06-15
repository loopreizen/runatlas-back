<?php

namespace App\Http\Controllers\Bhr;

use App\IataData;
use App\BasSupplier;
use App\Models\Flight;
use App\Models\FlightPlan;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class FlightPlanController extends Controller
{
    public function index()
    {
        $flight_plans = FlightPlan::all();
        return view('bhr.flight-plans.index', compact('flight_plans'));
    }

    public function show(FlightPlan $flight_plan)
    {
        return view('bhr.flight-plans.show', compact("flight_plan"));
    }

    public function create()
    {
        $iata_collection = IataData::select('iata_code', 'name')->where('type', 'large_airport')->orWhere('type', 'medium_airport')->get();
        foreach ($iata_collection as $airport)
        {
            $iata_data[$airport->iata_code] = "$airport->iata_code - $airport->name";
        }

        $suppliers = BasSupplier::select('code', 'brand')->get();
        foreach ($suppliers as $sup) {
            $bas_suppliers[$sup->code] = "$sup->code - $sup->brand";
        }
        
        return view('bhr.flight-plans.form', compact('iata_data', 'bas_suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'bas_supplier' => 'required',
            'start_port' => 'required',
            'flight_type' => 'required',
            'departure' => 'required|date_format:d-m-Y H:i|after:today',
        ]);

        $plan_code = "$request->bas_supplier:$request->start_port:" .strtoupper($request->flight_type).":".cpdate($request->departure)->format('YmdHi');
        $flight_plan = new FlightPlan();

        $flight_plan->plan_code = $plan_code;
        $flight_plan->bas_supplier = $request->bas_supplier;

        $flight_plan->concept = checkbox($request->concept);
        $flight_plan->transfer_included = checkbox($request->transfer_included);
        $flight_plan->transfer_optional = checkbox($request->transfer_optional);

        $flight_plan->start_port = $request->start_port;
        $flight_plan->flight_type = $request->flight_type;
        $flight_plan->departure = $request->departure;

        $flight_plan->total = $request->total;
        $flight_plan->extras = $request->extras;

        $flight_plan->save();

        return redirect()->route('bhr-flight_plans-show', [$flight_plan->id])->with('Flight plan has been created successfully');
    }

    public function edit(FlightPlan $flight_plan)
    {
        $iata_collection = IataData::select('iata_code', 'name')->where('type', 'large_airport')->orWhere('type', 'medium_airport')->get();
        foreach ($iata_collection as $airport) {
            $iata_data[$airport->iata_code] = "$airport->iata_code - $airport->name";
        }

        $suppliers = BasSupplier::select('code', 'brand')->get();
        foreach ($suppliers as $sup) {
            $bas_suppliers[$sup->code] = "$sup->code - $sup->brand";
        }

        return view('bhr.flight-plans.form', compact('iata_data', 'bas_suppliers', 'flight_plan'));
    }

    public function update(Request $request, FlightPlan $flight_plan)
    {
        $request->validate([
            'bas_supplier' => 'required',
            'start_port' => 'required',
            'flight_type' => 'required',
            'departure' => 'required|date_format:d-m-Y H:i|after:today',
        ]);

        $plan_code = "$request->bas_supplier:$request->start_port:" . strtoupper($request->flight_type) . ":" . cpdate($request->departure)->format('YmdHi');

        $flight_plan->plan_code = $plan_code;
        $flight_plan->bas_supplier = $request->bas_supplier;

        $flight_plan->concept = checkbox($request->concept);
        $flight_plan->transfer_included = checkbox($request->transfer_included);
        $flight_plan->transfer_optional = checkbox($request->transfer_optional);

        $flight_plan->start_port = $request->start_port;
        $flight_plan->flight_type = $request->flight_type;
        $flight_plan->departure = $request->departure;

        $flight_plan->total = $request->total;
        $flight_plan->extras = $request->extras;

        $flight_plan->save();

        return redirect()->route('bhr-flight_plans-show', [$flight_plan->id])->with('Flight plan has been created successfully');
    }

    public function remove(Request $request)
    {
        FlightPlan::findOrFail($request->flight_plan_id)->delete();
        return redirect()->route('bhr-flight_plans-home')->with('info_undo', "Flight plan has been deleted. <a href=\"" . route('bhr-flight_plans-restore', [$request->flight_plan_id]) . "\">Undo?</a>");
    }

    public function restore($flight_plan_id)
    {
        FlightPlan::withTrashed()->findOrFail($flight_plan_id)->restore();
        return redirect()->route('bhr-flight_plans-home')->with('success', "Flight plan has been restored");

    }

    public function destroy(Request $request)
    {
        return null;
    }
}
