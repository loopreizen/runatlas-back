<?php

namespace App\Models\Booking;

use App\Model;
use App\Models\Booking\Traveler;

class HotelRoom extends Model
{
    protected $table = 'booking_hotel_rooms';
    public $incrementing = false;
    protected $publicKey = "uuid";

    protected $casts = [
        'travelers' => 'object'
    ];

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

    public function getTravelersAttribute($value){
        foreach(json_decode($value) as $traveler)
        {
            $traveler = Traveler::where("uuid", $traveler)->first();
            $collection[] = $traveler;
        }
        return collect($collection);
    }
}
