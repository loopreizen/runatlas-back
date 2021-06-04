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
        return 'FLightPlan - index';
    }

    public function show($wp, FlightPlan $flightPlan)
    {
        return "FlightPlan - show";
    }

    public function create($wp)
    {
        return "Flight Plan - create";
    }

    public function store($wp, Request $request)
    {
        
    }

    public function edit($wp, FlightPlan $flightPlan)
    {
        return "Flight Plan - edit";
    }

    public function update($wp, Request $request, FlightPlan $flightPlan)
    {
        
    }

    public function destroy($wp, FlightPlan $flightPlan)
    {

    }

    public function restore($wp, FlightPlan $flightPlan)
    {
        
    }
}
