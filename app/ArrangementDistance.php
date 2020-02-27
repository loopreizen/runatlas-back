<?php

namespace App;

use Carbon\Carbon;
use Collective\Html\Eloquent\FormAccessible;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Spatie\Searchable\SearchResult;
use Spatie\Searchable\Searchable;

class ArrangementDistance extends Pivot implements Searchable
{
	use FormAccessible;
	
    public $incrementing = true;

	protected $dates = ['created_at', 'updated_at', 'event_date', 'deadline'];
	protected $casts = [
		'images' => 'object',
		'geo_expo' => 'object',
		'geo_start' => 'object',
		'geo_finish' => 'object',
	];

	protected $append = [
		'event_datetime',
		'event_time',
		'event_date_ymd',
		'event_date_dmy',
	];

	public function distance()
	{
		return $this->belongsTo('App\Distance', 'distance_uuid');
	}

	public function arrangement()
	{
		return $this->belongsTo('App\Arrangement');
	}

	public function library()
	{
		return $this->hasOne('App\Library', 'key');
	}

	public function files()
	{
		return $this->hasManyThrough('App\File', 'App\Library', 'key');
	}

	public function siblings()
	{
		return $this->hasMany('App\ArrangementDistance', 'arrangement_uuid', 'arrangement_uuid');
	}

	/**
	 * Mutators
	 */

	// Mutators here...

	/**
	 * Accessors
	 */
	public function getPrettyPriceAttribute()
	{
		return '€ '.number_format($this->price, 2, ',', '');
	}

	public function getExpoAddressAttribute()
	{
		return $this->geo_expo->address ?? null;
	}

	public function getStartAddressAttribute()
	{
		return $this->geo_start->address ?? null;
	}

	public function getFinishAddressAttribute()
	{
		return $this->geo_finish->address ?? null;
	}

	public function getEventDateAttribute($value)
	{
		return Carbon::parse($value)->format('d-m-Y H:i');
	}

	public function getEventDateYmdAttribute($value)
	{
		return Carbon::parse($this->event_date)->format('Y-m-d');
	}

	public function getEventDateDmyAttribute($value)
	{
		return Carbon::parse($this->event_date)->format('d-m-Y');
	}

	public function getEventTimeAttribute()
	{
		return Carbon::parse($this->event_date)->format('H:i');
	}

	public function getDeadlineAttribute($value)
	{
		return Carbon::parse($value)->format('d-m-Y');
	}

	/**
	 * Form accessors
	 */
	public function formEventDateAttribute($value)
	{
		return Carbon::parse($value)->format('Y-m-d');
	}

	public function formDeadlineAttribute($value)
	{
		return Carbon::parse($value)->format('Y-m-d');
	}

	public function formExpoAddressAttribute()
	{
		return $this->geo_expo->address ?? null;
	}

	public function formStartAddressAttribute()
	{
		return $this->geo_start->address ?? null;
	}

	public function formFinishAddressAttribute()
	{
		return $this->geo_finish->address ?? null;
	}

	public function formCoursemapAttribute()
	{
		return $this->images->coursemap ?? null;
	}

	/**
	 * Scopes
	 */

	public function scopeCheapest($query)
	{
		return $query->whereNotNull('price')->min('price');
	}

	public function scopeSellable($query)
	{
		return $query->where('concept', false)->where('sold_out', false)->where('offline', false);
	}

   /**
    * Searchable 
    */
	public function getSearchResult(): SearchResult
	{
		$url = route('bhr-arrangements-distances-edit', [$this->arrangement->webprofile_uuid, $this->arrangement->uuid, $this->distance_uuid]);
		return new SearchResult($this, $this->arrangement->webprofile->name." > ".$this->name, $url);
	}
}
