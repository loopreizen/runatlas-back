<?php

namespace App\Jobs;

use App\Models\Booking\Core;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\View;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class PrepareBookingXml implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Core $booking)
    {
        $this->booking = $booking;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $output = response()->view('xml.bas-response', ['booking' => $this->booking])->header('Content-Type', 'text/xml');
        Storage::disk('documents')->put('booking/xml/'.$this->booking->uuid.'.xml', $output);
        
    }
}
