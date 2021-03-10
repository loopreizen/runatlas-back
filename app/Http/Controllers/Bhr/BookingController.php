<?php

namespace App\Http\Controllers\Bhr;

use PDF;
use App\Http\Controllers\Controller;
use App\Models\Booking\Core;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($wp)
    {
        $bookings = Core::where('code', 'LIKE', "$wp->code%")->whereNotNull('email')->orderBy('created_at')->get();
        return view('bhr.bookings.index', compact('wp', 'bookings'));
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
    public function createPDF($wp, Core $booking) {
        // retreive all records from db
        $booking = Core::where('uuid', 'LIKE', "$booking->uuid")->firstOrFail();
  
        // share data to view
        view()->share('booking', $booking);
        $pdf = PDF::loadView('pdf_view', $booking);
  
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
    public function show($wp, Core $booking)
    {
        return view('bhr.bookings.show', compact('wp', 'booking'));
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
}
