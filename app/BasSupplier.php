<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BasSupplier extends Model
{
    protected $fillable = ["code", "brand", "name"];
}
