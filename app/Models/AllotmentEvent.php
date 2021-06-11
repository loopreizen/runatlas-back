<?php

namespace App\Models;

use App\Model;
use Collective\Html\Eloquent\FormAccessible;
use Illuminate\Database\Eloquent\SoftDeletes;

class AllotmentEvent extends Model
{
    use FormAccessible;
    use SoftDeletes;

    protected $casts = [];

    public function event()
    {
        return $this->belongsTo('App\Models\Event');
    }

    public function distance()
    {
        return $this->belongsTo('App\Distance');
    }
}
