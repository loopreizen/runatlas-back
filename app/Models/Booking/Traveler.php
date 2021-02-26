<?php

namespace App\Models\Booking;

use App\Model;

class Traveler extends Model
{
    protected $table = 'booking_travelers';
    public $incrementing = false;
    protected $publicKey = "uuid";


    /**
     * Relationships
     */

    public function core()
    {
        return $this->belongsTo(Core::class, 'uuid', 'booking_core_uuid');
    }
}
