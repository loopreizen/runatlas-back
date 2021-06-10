<?php

namespace App\Models;

use App\Model;

class AllotmentEvent extends Model
{

    protected $casts = [];

    public function event()
    {
        return $this->belongsTo('App\Models\Event');
    }

    public function distance()
    {
        return $this->belongsTo('App\Distance');
    }
}
