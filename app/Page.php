<?php

namespace App;

use Carbon\Carbon;
use Collective\Html\Eloquent\FormAccessible;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Searchable\SearchResult;
use Spatie\Searchable\Searchable;

class Page extends Model
{
	use FormAccessible;
	use SoftDeletes;

	protected $dates = ['deleted_at', 'created_at', 'updated_at'];
	protected $casts = [
		'concept' => 'boolean',
		'offline' => 'boolean',
		'header' => 'object'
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
