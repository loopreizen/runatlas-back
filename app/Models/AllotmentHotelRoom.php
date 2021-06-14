<?php

namespace App\Models;

use App\Model;
use Collective\Html\Eloquent\FormAccessible;
use Illuminate\Database\Eloquent\SoftDeletes;

class AllotmentHotelRoom extends Model
{
    use FormAccessible;
    use SoftDeletes;

    protected $dates = [
        'from',
        'till'
    ];

    protected $casts = [];

    public function hotel()
    {
        return $this->belongsTo('App\Hotel');
    }

    public function trips()
    {
        return $this->hasMany('App\Models\Trip');
    }

    public function formFromAttribute()
    {
        return $this->from->format("Y-m-d");
    }
}
