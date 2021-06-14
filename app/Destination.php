<?php

namespace App;

use App\Scopes\Site\WebProfileScope;
use Carbon\Carbon;
use Collective\Html\Eloquent\FormAccessible;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Searchable\SearchResult;
use Spatie\Searchable\Searchable;

class Destination extends Model implements Searchable
{
	use SoftDeletes;
	use FormAccessible;

    /**
     * The booting method of the model.
     *
     * @return void
     */
    protected static function boot()
    {
        parent::boot();
        // static::addGlobalScope(new WebProfileScope);
    }

	public $incrementing = false;

	protected $primaryKey = 'uuid';
	protected $dates = ['deleted_at', 'created_at', 'updated_at'];
	protected $casts = [
		'top_five' => 'object',
		'categories' => 'object',
		'images' => 'object',
		'concept' => 'boolean',
		'offline' => 'boolean',
	];

	public function getRouteKey()
	{
		return 'cleanname';
	}

	public function webprofile()
	{
		return $this->belongsTo('App\WebProfile');
	}

	public function hotels()
	{
		return $this->hasMany('App\Hotel');
	}

	// This will be the extra's
	public function excursions()
	{
		return $this->hasMany('App\Hotel');
	}

	public function arrangements()
	{
		return $this->hasMany('App\Arrangement');
	}

	public function library()
	{
		return $this->hasOne('App\Library', 'key');
	}

	public function files()
	{
		return $this->hasManyThrough('App\File', 'App\Library', 'key');
	}

	public function events()
	{
		return $this->hasMany('App\Models\Event');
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
	* Form accessors
	*/

	// Form accessors here..

   /**
    * Query scopes 
    */

   public function whereCountry($query, $value)
   {
   		return $query->where('country', $value)->orWhere('country_isocode', $value);
   }

   /**
    * Searchable 
    */
	public function getSearchResult(): SearchResult
	{
		$url = route('bhr-destinations-show', [$this->webprofile_uuid, $this->uuid]);
		return new SearchResult($this, $this->webprofile->name." > ".$this->name, $url);
	}
}
