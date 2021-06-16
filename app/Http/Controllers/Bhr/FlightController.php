<?php

namespace App\Http\Controllers\Bhr;

use App\IataData;
use App\BasSupplier;
use App\Models\Flight;
use App\Models\FlightPlan;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class FlightController extends Controller
{
    public function index()
    {
        return 'Flight - index';
    }

    public function show(FlightPlan $fp, Flight $flight)
    {
        return "Flight - show";
    }

    public function create(FlightPlan $fp)
    {
        $iata_collection = IataData::select('iata_code', 'name')->where('type', 'large_airport')->orWhere('type', 'medium_airport')->get();
        foreach ($iata_collection as $airport) {
            $iata_data[$airport->iata_code] = "$airport->iata_code - $airport->name";
        }
        
        return view('bhr.flights.form', compact('fp', 'iata_data'));
    }

    public function store(FlightPlan $fp, Request $request)
    {
        $request->validate([
            'number' => 'required',
            'carrier' => 'required',
            'departure' => 'required|date_format:d-m-Y H:i|after:today',
            'arrival' => 'required|date_format:d-m-Y H:i|after:today',
            'base_port' => 'required',
            'foreign_port' => 'required'
        ]);

        $flight = new Flight();

        $flight->flight_plan_id = $fp->id;
        $flight->number = $request->number;
        $flight->carrier = $request->carrier;
        $flight->class = $request->class;
        $flight->departure = $request->departure;
        $flight->arrival = $request->arrival;
        $flight->base_port = $request->base_port;
        $flight->foreign_port = $request->foreign_port;

        $flight->save();

        return redirect()->route('bhr-flight_plans-show', [$fp->id])->with('success', 'Flight has been added to ' . $fp->code);
    }

    public function edit(FlightPlan $fp, Flight $flight)
    {
        $iata_collection = IataData::select('iata_code', 'name')->where('type', 'large_airport')->orWhere('type', 'medium_airport')->get();
        foreach ($iata_collection as $airport) {
            $iata_data[$airport->iata_code] = "$airport->iata_code - $airport->name";
        }

        return view('bhr.flights.form', compact('fp', 'iata_data', 'flight'));
    }

    public function update(FlightPlan $fp, Request $request, Flight $flight)
    {
        $request->validate([
            'number' => 'required',
            'carrier' => 'required',
            'departure' => 'required|date_format:d-m-Y H:i|after:today',
            'arrival' => 'required|date_format:d-m-Y H:i|after:today',
            'base_port' => 'required',
            'foreign_port' => 'required'
        ]);

        $flight->number = $request->number;
        $flight->carrier = $request->carrier;
        $flight->class = $request->class;
        $flight->departure = $request->departure;
        $flight->arrival = $request->arrival;
        $flight->base_port = $request->base_port;
        $flight->foreign_port = $request->foreign_port;

        $flight->save();

        return redirect()->route('bhr-flight_plans-show', [$fp->id])->with('success', 'Flight has been added to ' . $fp->code);
    }

    public function remove(FlightPlan $fp, Request $request)
    {
        Flight::findOrFail($request->flight_id)->delete();
        return redirect()->route('bhr-flight_plans-show', [$fp->id])->with('info_undo', "Flight has been deleted. <a href=\"" . route('bhr-flight_plans-flights-restore', [$fp->id, $request->flight_id]) . "\">Undo?</a>");
    }

    public function restore(FlightPlan $fp, $flight_id)
    {
        Flight::withTrashed()->findOrFail($flight_id)->restore();
        return redirect()->route('bhr-flight_plans-show', [$fp->id])->with('success', "Flight has been restored");
    }


    public function destroy(FlightPlan $fp, Flight $flight)
    {
        return null;
    }
}
