<?php

namespace App\Models;

use App\Model;
use Collective\Html\Eloquent\FormAccessible;
use Illuminate\Database\Eloquent\SoftDeletes;

class AllotmentHotelRoom extends Model
{
    use FormAccessible;
    use SoftDeletes;

    public function hotel()
    {
        return $this->belongsTo('App\Hotel');
    }

    public function trips()
    {
        return $this->hasMany('App\Models\Trip');
    }
}
