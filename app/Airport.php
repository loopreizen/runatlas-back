<?php

namespace App;

use Collective\Html\Eloquent\FormAccessible;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Searchable\SearchResult;
use Spatie\Searchable\Searchable;

class Airport extends Model implements Searchable
{
	use FormAccessible;
	use SoftDeletes;

	public $incrementing = false;
	protected $primaryKey = 'uuid';
	protected $dates = ['deleted_at', 'created_at', 'updated_at'];
	protected $casts = [
		'geo' => 'object',
		'concept' => 'boolean',
		'offline' => 'boolean',
	];

	public function getRouteKey(){
		return 'cleanname';
	}

	/**
	 * Relations
	 */
	public function webprofile(){
		return $this->belongsTo('App\WebProfile');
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

	public function scopeCheapest($query)
	{
		return $query->whereNotNull('price')->min('price');
	}

	public function scopeSellable($query)
	{
		return $query->where('arrangement_airport.offline', false)->where('arrangement_airport.concept', false)->where('arrangement_airport.sold_out', false);
	}

	public function scopeLowest($query)
	{
		$data = $query->sellable()->orderBy('price')->get(['price']);
		if($data->isNotEmpty())
			return $query->where('price', $data->min('price'))->first(['price']);

		return false;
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
