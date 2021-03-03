<?php

namespace App\Models\Booking;

use App\Model;
use App\Models\Booking\Traveler;

class HotelRoom extends Model
{
    protected $table = 'booking_hotel_rooms';
    public $incrementing = false;


    /**
     * Relationships
     */

    public function core()
    {
        return $this->belongsTo(Core::class, 'booking_core_uuid');
    }

    public function hotel()
    {
        return $this->belongsTo("App\Hotel");
    }

    public function traveler()
    {
        return $this->belongsTo(Traveler::class, 'travelers', 'uuid');
    }
}
