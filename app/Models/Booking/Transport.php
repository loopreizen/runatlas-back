<?php

namespace App\Models\Booking;

use App\Model;

class Transport extends Model
{
    protected $table = 'booking_transports';
    public $incrementing = false;


    /**
     * Relationships
     */

    public function core()
    {
        return $this->belongsTo(Core::class, 'booking_core_uuid');
    }
}
