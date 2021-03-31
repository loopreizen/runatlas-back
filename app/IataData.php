<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class IataData extends Model
{
    protected $fillable = [
        "ident",
        "type",
        "name",
        "continent",
        "iso_country",
        "iso_region",
        "municipality",
        "gps_code",
        "local_code",
        "iata_code",
        "coordinates",
    ];
}
