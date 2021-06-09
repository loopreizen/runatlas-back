<?php

namespace App\Models;

use App\Model;

class AllotmentHotel extends Model
{
    public function hotel()
    {
        return $this->belongsTo('App\Hotel');
    }
}
