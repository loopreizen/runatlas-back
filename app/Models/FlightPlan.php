<?php

namespace App\Models;

use App\Model;

class FlightPlan extends Model
{

    protected $dates = [
        'departure'
    ];
    protected $casts = [];


    /*
    * Relationships
    */
    public function flights()
    {
        return $this->hasMany('App\Models\Flight');
    }

}
