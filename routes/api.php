<?php

use App\Models\Booking\Core;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/test/{booking}', function(Core $booking){
    $flight = count($booking->transports) <= 1 ?: $booking->transports->first()->arrangement_airport;
    $chosen_hotel = $booking->hotel_rooms->first()->hotel;
    $payment = $booking->payments->where('status', 'paid')->first();

    $output = response()->view('xml.bas-response', compact('booking', 'flight', 'chosen_hotel', 'payment'))->header('Content-Type', 'text/xml');
    Storage::disk('documents')->put('booking/xml/' . $booking->uuid . '.xml', $output);
    return $output;
});