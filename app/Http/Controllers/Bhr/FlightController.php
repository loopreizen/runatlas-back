<?php

namespace App\Http\Controllers\Bhr;

use App\Models\Flight;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class FlightController extends Controller
{
    public function index()
    {
        return 'Flight - index';
    }

    public function show($wp, Flight $flight)
    {
        return "Flight - show";
    }

    public function create($wp)
    {
        return "Flight Plan - create";
    }

    public function store($wp, Request $request)
    {
    }

    public function edit($wp, Flight $flight)
    {
        return "Flight Plan - edit";
    }

    public function update($wp, Request $request, Flight $flight)
    {
    }

    public function destroy($wp, Flight $flight)
    {
    }
}
