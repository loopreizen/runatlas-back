<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FlightPlan extends Model
{
    public function flights()
    {
        return $this->hasMany('App\Models\Flight');
    }

    public function events()
    {
        return $this->belognsToMany('App\Event', 'allotment_flight_plan');
    }
}
