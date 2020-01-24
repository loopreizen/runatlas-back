<?php

namespace App;

use App\ArrangementHotel;
use Collective\Html\Eloquent\FormAccessible;
use Illuminate\Database\Eloquent\Model;
use Spatie\Searchable\SearchResult;
use Spatie\Searchable\Searchable;

class Booking extends Model implements Searchable
{
	use FormAccessible;

	public $incrementing = false;

	protected $primaryKey = 'uuid';
	protected $dates = ['created_at', 'updated_at'];
	protected $casts = [
		'insurance' => 'object',
		'bibs' => 'object',
	];

	/**
	 * Relations
	 */

	public function arrangement()
	{
		return $this->belongsTo('App\Arrangement');
	}

	public function hotel()
	{
		return $this->belongsTo('App\Hotel', 'arrangement_hotel_uuid', 'uuid');
	}

	public function airport()
	{
		return $this->belongsTo('App\Airport', 'arrangement_airport_uuid', 'uuid');
	}

	public function travelers()
	{
		return $this->hasMany('App\Traveler');
	}

	public function leader()
	{
		return $this->hasOne('App\Traveler')->leader();
	}

	public function hotel_package()
	{
		return $this->belongsTo('App\ArrangementHotel', 'hotel_pivot_id', 'id');
	}

	public function airport_package()
	{
		return $this->belongsTo('App\ArrangementAirport', 'airport_pivot_id', 'id');
	}

	/**
	 * Mutators
	 */

	// Mutators here..

	/**
	 * Accessors
	 */

	public function getFullNameAttribute()
	{
		return "{$this->title}. {$this->first_name} {$this->last_name}";
	}

	public function getIceFullNameAttribute()
	{
		return "{$this->ice_title}. {$this->ice_first_name} {$this->ice_last_name}";
	}

	public function getAddressLineAttribute()
	{
		return "{$this->address}, {$this->zipcode}";
	}

	public function getFullAddressAttribute()
	{
		return "{$this->address}, {$this->zipcode}, {$this->city}";
	}

	/**
	 * Form Accessors
	 */

	// Form Accessors here..

	/**
	 * Scopes
	 */

	public function scopeHotelPrice()
	{
		
	}

	/**
     * Searchable 
     */
	public function getSearchResult(): SearchResult
	{
		// $url = route('bhr-destinations-show', [$this->webprofile_uuid, $this->uuid]);
		// return new SearchResult($this, $this->webprofile->name." > ".$this->name, $url);
	}

}
