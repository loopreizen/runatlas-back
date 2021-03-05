<?php

namespace App\Models\Booking;

use App\Model;
use App\Models\Booking\Bib;

class Traveler extends Model
{
    protected $table = 'booking_travelers';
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
        return $this->belongsTo(Core::class, 'uuid', 'booking_core_uuid');
    }

    public function bibs()
    {
        return $this->hasMany(Bib::class, 'booking_traveler_uuid');
    }
}
