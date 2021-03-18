<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contact extends Model
{
	use SoftDeletes;

	protected $dates = ['deleted_at', 'created_at', 'updated_at'];
	protected $casts = [];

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
