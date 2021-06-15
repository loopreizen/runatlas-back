<?php

namespace App\Models;

use App\Exceptions\NotImplemented;
use App\Model;
use Collective\Html\Eloquent\FormAccessible;
use Illuminate\Database\Eloquent\SoftDeletes;

class FlightPlan extends Model
{
    use FormAccessible;
    use SoftDeletes;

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

    public function transfers()
    {
        throw new NotImplemented();
    }

    /*
    * Accessors
    */

    /*
    *   Form Accessors
    */
    public function formDepartureAttribute($value)
    {
        return cpdate($value)->format('d-m-Y H:i');
    }
}
