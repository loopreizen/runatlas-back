<?php

namespace App;

use Illuminate\Database\Eloquent\Relations\Pivot;

class ArrangementAirport extends Pivot
{
    public $incrementing = true;

	protected $dates = ['created_at', 'updated_at'];
	protected $casts = [
		'offline' => 'boolean',
		'concept' => 'boolean',
		'sold_out' => 'boolean',
		'transfer_included' => 'boolean',
		'transfer_optional' => 'boolean',
	];


	/**
	 * Relationships
	 */
	public function siblings()
	{
		return $this->hasMany('App\ArrangementAirport', 'arrangement_uuid', 'arrangement_uuid');
	}

	public function airport()
	{
		return $this->belongsTo('App\Airport');
	}

	public function arrangement()
	{
		return $this->belongsTo('App\Arrangement');
	}

	/**
	 * Accessors
	 */
	public function getPrettyPriceAttribute()
	{
		return "€ ".number_format($this->price, 2, ',', '');
	}

	public function getPrettyTransferPriceAttribute()
	{
		return "€ ".number_format($this->transfer_price, 2, ',', '');
	}

	/**
	 * Scopes
	 */
	public function scopeCheapest($query)
	{
		return $query->whereNotNull('price')->min('price');
	}
}
