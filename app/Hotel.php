<?php

namespace App;

use Carbon\Carbon;
use Collective\Html\Eloquent\FormAccessible;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Searchable\SearchResult;
use Spatie\Searchable\Searchable;

class Hotel extends Model implements Searchable
{
	use SoftDeletes;
	use FormAccessible;

	public $incrementing = false;

	protected $primaryKey = 'uuid';
	protected $dates = ['deleted_at', 'created_at', 'updated_at'];

	protected $casts = [
		'offline' => 'boolean',
		'concept' => 'boolean',
		'allotment' => 'boolean',
		'geo' => 'object',
		'images' => 'object',
	];

	/**
	 * Relations
	 */

	public function destination()
	{
		return $this->belongsTo('App\Destination');
	}

	public function library()
	{
		return $this->hasOne('App\Library', 'key');
	}

	public function files()
	{
		return $this->hasManyThrough('App\File', 'App\Library', 'key');
	}

	public function arrangements()
	{
		return $this->belongsToMany('App\Arrangement');
	}

	public function basSupplier()
	{
		return $this->belongsTo('App\BasSupplier', 'bas_supplier', 'code');
	}

	/**
	 * Mutators
	 */

	public function setAddressAttribute()
	{
		//
	}

	/**
	 * Accessors
	 */
	public function getAddressAttribute()
	{
		return $this->geo->address ?? null;
	}

	/**
	 * Form accessors
	 */
	public function formAddressAttribute()
	{
		return $this->geo->address ?? null;
	}

	/**
	 * Scopes
	 */

	public function scopeSellable($query)
	{
		return $query->where('offline', false)->where('sold_out', false)->whereNotNull('price');
	}

	public function scopeCheapest($query)
	{
		return $query->sellable()->min('price');
	}

	public function scopeLowest($query)
	{
		$data = $query->sellable()->orderBy('price')->get(['price', 'single_room_fee', 'profit']);
		return $query->where('price', $data->min('price'))->first(['price', 'single_room_fee', 'profit']);
	}

	public function scopeLowestRaw($query)
	{
		$data = $query->orderBy('price')->get(['price', 'single_room_fee', 'profit']);
		return $query->where('price', $data->min('price'))->first(['price', 'single_room_fee', 'profit']);
	}

	/**
	 * Searchable
	 */
	public function getSearchResult(): SearchResult
	{
		$url = route('bhr-hotels-show', [$this->destination_uuid, $this->uuid]);
		return new SearchResult($this, $this->destination->webprofile->name." > ".$this->destination->name." > ".$this->name, $url);
	}
}
