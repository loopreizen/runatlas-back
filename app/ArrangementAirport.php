<?php

namespace App;

use Carbon\Carbon;
use Collective\Html\Eloquent\FormAccessible;
use Illuminate\Database\Eloquent\Relations\Pivot;

class ArrangementAirport extends Pivot
{
	use FormAccessible;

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

	public function basSupplier()
	{
		return $this->belongsTo('App\BasSupplier', 'bas_supplier', 'code');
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
	 * Form Accessors
	 */
	public function getDepartureFromDateAttribute($value)
	{
		return Carbon::parse($value)->format('Y-m-d\\TH:i');
	}

	public function getDepartureTillDateAttribute($value)
	{
		return Carbon::parse($value)->format('Y-m-d\\TH:i');
	}

	public function getHomecomingFromDateAttribute($value)
	{
		return Carbon::parse($value)->format('Y-m-d\\TH:i');
	}

	public function getHomecomingTillDateAttribute($value)
	{
		return Carbon::parse($value)->format('Y-m-d\\TH:i');
	}

	/**
	 * Scopes
	 */
	public function scopeCheapest($query)
	{
		return $query->whereNotNull('price')->min('price');
	}
}
