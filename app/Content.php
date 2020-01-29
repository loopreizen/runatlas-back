<?php

namespace App;

class Content extends Model
{
	use FormAccessible;
	use SoftDeletes;

	protected $dates = ['deleted_at', 'created_at', 'updated_at'];
	protected $casts = [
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


	/**
	 * Accessors
	 */


	/**
	 * Form accessors
	 */


	/**
	 * Scopes
	 */
}
