<?php

namespace App\Models;

use App\Model;

class AllotmentFlightPlan extends Model
{
    public function flight_plan()
    {
        return $this->belongsTo('App\Models\FlightPlan');
    }
}
