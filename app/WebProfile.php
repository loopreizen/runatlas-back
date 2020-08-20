<?php

namespace App;

use App\Destination;
use Carbon\Carbon;
use Collective\Html\Eloquent\FormAccessible;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Searchable\SearchResult;
use Spatie\Searchable\Searchable;

class WebProfile extends Model implements Searchable
{
	use SoftDeletes;
	use FormAccessible;

	public $incrementing = false;

	protected $primaryKey = 'uuid';
	protected $dates = ['deleted_at', 'created_at', 'updated_at'];
	protected $casts = [
		'top_five' => 'object',
		'categories' => 'object',
		'destination_spotlight' => 'object',
	];

	public function destinations()
	{
		return $this->hasMany('App\Destination', 'webprofile_uuid');
	}

	public function distances()
	{
		return $this->hasMany('App\Distance', 'webprofile_uuid');
	}

	public function arrangements()
	{
		return $this->hasMany('App\Arrangement', 'webprofile_uuid');
	}

	public function airports()
	{
		return $this->hasMany('App\Airport', 'webprofile_uuid');
	}

	/* Accessors */
	public function getName($value)
	{
		return ucfirst($value);
	}

	/* Searchable */
	public function getSearchResult(): SearchResult
	{
		$url = route('bhr-webprofiles-show', $this->uuid);
		return new SearchResult($this, $this->name, $url);
	}
}