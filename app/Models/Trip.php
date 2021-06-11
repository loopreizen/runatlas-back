<?php

namespace App\Models;

use App\Model;

class Trip extends Model
{
    public function event()
    {
        return $this->belongsTo('App\Models\Event');
    }

    public function allotment_events()
    {
        return $this->hasMany('App\Models\AllotmentEvents');
    }

    public function allotment_hotels()
    {
        return $this->hasMany('App\Models\AllotmentHotels');
    }

    public function allotment_flight_plans()
    {
        return $this->hasMany('App\Models\AllotmentFlightPlan');
    }
}
