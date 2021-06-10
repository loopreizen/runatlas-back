<?php

namespace App\Models;

use App\Model;

class AllotmentHotelRoom extends Model
{
    public function hotel()
    {
        return $this->belongsTo('App\Hotel');
    }
}
