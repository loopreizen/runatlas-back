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
        $this->hasMany('App\Arrangement');
    }

    public function destination()
    {
        $this->belongsTo('App\Destination');
    }

    public function webprofile()
    {
        $this->belongsTo('App\Webprofile');
    }
}
