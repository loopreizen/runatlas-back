<?php

namespace App;

use Collective\Html\Eloquent\FormAccessible;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use SoftDeletes;
    use FormAccessible;

    protected $dates = [];

    protected $casts = [
        'slides' => 'object',
        'geo_start' => 'object',
        'geo_finish' => 'object',
        'geo_expo' => 'object',
    ];

    protected $appends = [];

    public function arrangements()
    {
        return $this->hasMany('App\Arrangement');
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
}
