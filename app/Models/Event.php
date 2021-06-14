<?php

namespace App\Models;

use App\Model;
use Collective\Html\Eloquent\FormAccessible;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use SoftDeletes;
    use FormAccessible;

    protected $dates = [
        'due_date'
    ];

    protected $casts = [
        'slides' => 'object',
        'geo_start' => 'object',
        'geo_finish' => 'object',
        'geo_expo' => 'object',
    ];

    protected $appends = [];

    public function trips()
    {
        return $this->hasMany('App\Models\Trip');
    }

    # These two don't belong here..
    // public function allotment_hotel_rooms()
    // {
    //     return $this->hasMany('App\Models\AllotmentHotelRoom');
    // }

    // public function allotment_flight_plans()
    // {
    //     return $this->hasMany('App\Models\AllotmentFlightPlan');
    // }

    public function allotment_events()
    {
        return $this->hasMany('App\Models\AllotmentEvent');
    }

    public function destination()
    {
        return $this->belongsTo('App\Destination');
    }

    public function webprofile()
    {
        return $this->belongsTo('App\Webprofile');
    }

    public function basSupplier()
    {
        return $this->belongsTo('App\BasSupplier', 'bas_supplier_code', 'code');
    }

    /*
    # Accessors
    */
    public function getExpoAddressAttribute()
    {
        return $this->geo_expo->address ?? null;
    }

    public function getStartAddressAttribute()
    {
        return $this->geo_start->address ?? null;
    }

    public function getFinishAddressAttribute()
    {
        return $this->geo_finish->address ?? null;
    }

    /*
    # Form Accessors
    */
    public function formExpoAddressAttribute()
    {
        return $this->geo_expo->address ?? null;
    }

    public function formStartAddressAttribute()
    {
        return $this->geo_start->address ?? null;
    }

    public function formFinishAddressAttribute()
    {
        return $this->geo_finish->address ?? null;
    }

    /**
     * Checks
     */

    public function isInConcept()
    {
        return $this->concept === 1;
    }

    public function isOnline()
    {
        return !$this->isInConcept() &&
        $this->offline === 0;
    }

    public function isSoldOut()
    {
        return $this->isOnline() &&
        $this->sold_out === 1;
    }

    public function isCancelled()
    {
        return $this->isOnline() &&
        $this->cancelled === 1;
    }

    public function isSellable()
    {
        return $this->isOnline() &&
        !$this->isSoldOut() &&
        !$this->isCancelled();
    }

    public function isPreSignUp()
    {
        return $this->isOnline() &&
        $this->pre_sign_up === 1;
    }

    public function isBookable()
    {
        return $this->isSellable() &&
        !$this->isExpired() &&
        !$this->isPreSignUp();
    }

    public function inSpotlight()
    {
        return $this->isBookable() &&
        $this->spotlight === 1;
    }
}
