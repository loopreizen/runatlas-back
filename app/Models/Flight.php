<?php

namespace App\Models;

use App\Model;
use Collective\Html\Eloquent\FormAccessible;
use Illuminate\Database\Eloquent\SoftDeletes;

class Flight extends Model
{
    use FormAccessible;
    use SoftDeletes;

    protected $casts = [];
    protected $dates = [
        'departure',
        'arrival',
    ];

    /*
    * Relationships
    */
    public function flight_plan()
    {
        return $this->belongsTo('App\Models\FlightPlan');
    }


    /*
    * Form Accessors
    */

    public function formDepartureAttribute($value)
    {
        return cpdate($value)->format('d-m-Y H:i');
    }

    public function formArrivalAttribute($value)
    {
        return cpdate($value)->format('d-m-Y H:i');
    }
}
