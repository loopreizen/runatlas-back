<?php

namespace App;

use App\BookingCore;

class BookingTraveler extends Model
{
    public $incrementing = false;
    protected $publicKey = "uuid";


    /**
     * Relationships
     */

    public function core()
    {
        return $this->belongsTo(BookingCore::class, 'booking_core_uuid', 'uuid');
    }
}
