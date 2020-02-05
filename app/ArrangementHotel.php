<?php

namespace App;

use Illuminate\Database\Eloquent\Relations\Pivot;

class ArrangementHotel extends Pivot
{
    public $incrementing = true;

	protected $dates = ['created_at', 'updated_at'];
	protected $casts = [];

	public function siblings()
	{
		return $this->hasMany('App\ArrangementHotel', 'arrangement_uuid', 'arrangement_uuid');
	}

	public function hotel()
	{
		return $this->belongsTo('App\Hotel');
	}

	public function arrangement()
	{
		return $this->belongsTo('App\Arrangement');
	}

	/**
	 * Mutators
	 */

	/**
	 * Accessors
	 */
	public function getTotalSinglePriceAttribute()
	{
		return $this->price+$this->single_room_fee;
	}

	public function getPrettyPriceAttribute()
	{
		return '€ '.number_format($this->price, 2, ',', '');
	}

	public function getPrettySingleRoomFeeAttribute()
	{
		return '€ '.number_format($this->single_room_fee, 2, ',', '');
	}

	public function getPrettyProfitAttribute()
	{
		return '€ '.number_format($this->profit, 2, ',', '');
	}

	/**
	 * Form Accessors
	 */

	/**
	 * Scopes
	 */

	public function scopeCheapest($query)
	{
		return $query->whereNotNull('price')->min('price');
	}
}
