<?php

namespace App\Models\Booking;

use App\Model;
use App\Models\Booking\Traveler;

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

    public function traveler()
    {
        return $this->belongsTo(Traveler::class, 'booking_traveler_uuid', 'uuid');
    }
}
