<?php

namespace App\Http\Controllers\Bhr;

use App\Models\Booking\Core;
use Illuminate\Http\Request;
use TeamTNT\TNTSearch\TNTSearch;
use Barryvdh\DomPDF\Facade as PDF;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if(request()->get('q'))
        {
            $tnt = new TNTSearch;
            $bookings = Core::search(request()->get('q'))->get();   
        } else {
            $bookings = Core::whereNotNull('email')->get();
        }

        return view('bhr.bookings.index', compact('bookings'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    // Generate PDF
    public function createPDF(Core $booking) {
        // retreive all records from db
        $booking = Core::where('uuid', 'LIKE', "$booking->uuid")->firstOrFail();
        // share data to view
        view()->share('booking', $booking);
        $pdf = PDF::loadView('booking_pdf', $booking);
        // download PDF file with download method
        return $pdf->download('booking.pdf');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Core $booking)
    {
        return view('bhr.bookings.show', compact('booking'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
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
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function basXml(Core $booking)
    {
        $flight = count($booking->transports) >= 1 ? $booking->transports->first()->arrangement_airport : null;
        $chosen_hotel = $booking->hotel_rooms->first()->hotel;
        $payment = $booking->payments->where('status', 'paid')->first();

        $file_contents = View::make('xml.bas-response', compact('booking', 'flight', 'chosen_hotel', 'payment'))->render();
        Storage::disk('documents')->put('booking/xml/' . $booking->uuid . '.xml', $file_contents);
        return Response::make($file_contents, 200)->header('Content-Type', 'application/xml');

        // $output = response()->view('xml.bas-response', compact('booking', 'flight', 'chosen_hotel', 'payment'))->header('Content-Type', 'application/xml');
        // Storage::disk('documents')->put('booking/xml/' . $booking->uuid . '.xml', $output);
        // return $output;
    }

    public function postBasXml(Core $booking)
    {
        $response = Http::withHeaders(['Content-Type' => 'application/xml'])
                        ->withBody(Storage::disk('documents')->get('booking/xml/' . $booking->uuid . '.xml'), 'application/xml')
                        ->post('https://accept.2bas.nl/basV2/extern/loopreizen/pssr.php');
        
        $response->throw();
        
    }
}
