<?php

namespace App\Models\Booking;

use App\ArrangementAirport;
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

    public function arrangement_airport()
    {
        return $this->belongsTo(ArrangementAirport::class, 'arrangement_airport_pivot_id', 'id');
    }
}
