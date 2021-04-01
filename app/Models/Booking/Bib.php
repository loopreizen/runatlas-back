<?php

namespace App\Models\Booking;

use App\Model;

use App\Models\Booking\Traveler;

class Bib extends Model
{
    protected $table = 'booking_bibs';
    public $incrementing = false;


    /**
     * Relationships
     */

    public function core()
    {
        return $this->belongsTo(Core::class, 'booking_core_uuid');
    }

    public function arrangement()
    {
        return $this->belongsTo("App\Arrangement");
    }

    public function traveler()
    {
        return $this->belongsTo(Traveler::class, 'booking_traveler_uuid', 'uuid');
    }
}
