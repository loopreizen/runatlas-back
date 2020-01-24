<?php

namespace App;

class Ambassador extends Model
{

	public $incrementing = false;

	protected $primaryKey = 'uuid';
	protected $dates = ['deleted_at', 'created_at', 'updated_at'];
	protected $casts = [];
	protected $appends = ['departure_date_raw'];

	/**
	 * Relations
	 */
	public function webprofile()
	{
		return $this->belongsTo('App\Webprofile');
	}

	/**
	 * Mutators
	 */

	// Mutators here..

	/**
	 * Accessors
	 */

	// Accessors here..

	/**
	 * FormAccessors
	 */

	// FormAccessors here..

	/**
	 * Scopes
	 */

	// Scopes here..
}
