<?php

namespace App;

use Collective\Html\Eloquent\FormAccessible;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Searchable\SearchResult;
use Spatie\Searchable\Searchable;

class Distance extends Model
{
	public $incrementing = false;
	protected $primaryKey = 'uuid';
	protected $dates = ['deleted_at', 'created_at', 'updated_at'];
	protected $casts = [];

   /**
	* Relations
	*/

	public function webprofile(){
		return $this->belongsTo('App\WebProfile');
	}

	public function arrange(){
		return $this->hasMany('App\Arrangement');
	}

	public function arrangement()
	{
		return $this->belongsToMany('App\Arrangement')
					->using('App\ArrangementDistance')
					->as('package')
					->withPivot('name','cleanname','price','event_date','deadline','intro','including','excluding','pasta','expo','course','geo_start','geo_finish','geo_expo','images')
					->withTimestamps()
					->orderBy('length', 'DESC');
	}

	/**
	 * Mutators
	 */

	/**
	 * Accessors
	 */

	/**
	 * Form accessors
	 */

	/**
     * Scopes 
     */

	public function scopeCheapest($query)
	{
		return $query->whereNotNull('price')->min('price');
	}

   /**
    * Searchable 
    */
}
