<?php

namespace App;

use Collective\Html\Eloquent\FormAccessible;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ambassador extends Model
{

	use FormAccessible;
	use SoftDeletes;

	public $incrementing = false;

	protected $primaryKey = 'uuid';
	protected $dates = ['deleted_at', 'created_at', 'updated_at'];
	protected $casts = [
		'images' => 'object',
		'socials' => 'object',
	];
	protected $appends = ['departure_date_raw'];

	/**
	 * Relations
	 */
	public function webprofile()
	{
		return $this->belongsTo('App\WebProfile');
	}

	public function library()
	{
		return $this->hasOne('App\Library', 'key');
	}

	public function files()
	{
		return $this->hasManyThrough('App\File', 'App\Library', 'key');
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
		return "{$this->first_name} {$this->last_name}";
	}

	/**
	 * FormAccessors
	 */

	// FormAccessors here..

	/**
	 * Scopes
	 */

	// Scopes here..
}
