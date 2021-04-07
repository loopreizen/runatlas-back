<?php

namespace App;

use App\Scopes\Site\HasBibAndHotelScope;
use App\Scopes\Site\PublishedScope;
use App\Scopes\Site\WebProfileScope;
use Carbon\Carbon;
use Collective\Html\Eloquent\FormAccessible;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Searchable\SearchResult;
use Spatie\Searchable\Searchable;

class Arrangement extends Model implements Searchable
{
	use FormAccessible;
	use SoftDeletes;

    /**
     * The "booting" method of the model.
     *
     * @return void
     */
    protected static function boot()
    {
        parent::boot();
        // static::addGlobalScope(new WebProfileScope);
        // static::addGlobalScope(new HasBibAndHotelScope);
        // static::addGlobalScope(new PublishedScope);
    }

	public $incrementing = false;

	protected $primaryKey = 'uuid';
	protected $dates = [
		'deleted_at', 
		'created_at', 
		'updated_at', 
		'departure_date', 
		'homecoming_date', 
		'bookable_from_date', 
		'bookable_till_date', 
		'event_date', 
		'deadline'];

	protected $casts = [
		'day_by_day' => 'object',
		'images' => 'object',
		'slides' => 'object',
		'geo_start' => 'object',
		'geo_finish' => 'object',
		'geo_expo' => 'object',
		'day_by_day' => 'object',
		'concept' => 'boolean',
		'offline' => 'boolean',
		'sold_out' => 'boolean',
		'cancelled' => 'boolean',
		'limited' => 'boolean',
		'spotlight' => 'boolean',
		'allotment' => 'boolean',
		'no_date_known' => 'boolean',
		'pre_sign_up' => 'boolean',
		'shirt_excluded' => 'boolean'
	];
	protected $appends = [
		'departure_date_raw',
		'event_datetime',
		'event_time',
		'event_date_ymd',
		'event_date_dmy',
	];

	/**
	 * Relations
	 */
	public function webprofile()
	{
		return $this->belongsTo('App\WebProfile');
	}

	public function destination()
	{
		return $this->belongsTo('App\Destination');
	}

	public function distance()
	{
		return $this->belongsTo('App\Distance');
	}

	public function library()
	{
		return $this->hasOne('App\Library', 'key');
	}

	public function files()
	{
		return $this->hasManyThrough('App\File', 'App\Library', 'key');
	}

	public function siblings()
	{
		return $this->hasMany('App\Arrangement', 'destination_uuid', 'destination_uuid');
	}

	public function airports()
	{
		return $this->belongsToMany('App\Airport', 'arrangement_airport')
					->using('App\ArrangementAirport')
					->as('package')
					->withPivot('organizer','price','transfer_price','base_haven','foreign_haven','departure_from_date','departure_till_date','homecoming_from_date','homecoming_till_date','description','transfer_included','transfer_optional')
					->withTimestamps()
					->orderBy('name');
	}

	public function hotels()
	{
		return $this->belongsToMany('App\Hotel')
					->using('App\ArrangementHotel')
					->as('package')
					->withPivot('price', 'sold_out', 'on_request', 'single_room_fee', 'profit', 'description')
					->withTimestamps()
					->orderBy('name');
	}

	public function distances()
	{
		return $this->belongsToMany('App\Distance')
					->using('App\ArrangementDistance')
					->as('package')
					->withPivot('id','name','cleanname','url_slug','price','library_uuid','concept','spotlight','offline','sold_out','allotment','event_date','deadline','intro','description','including','excluding','pasta','expo','course','warming_up','weather','time_limit','event_memory','geo_start','geo_finish','geo_expo','images')
					->withTimestamps()
					->orderBy('length', 'DESC');
	}

	/**
	 * Mutators
	 */

	// Mutators here..

	/**
	 * Accessors
	 */
	public function getDepartureDateAttribute($value)
	{
		return Carbon::parse($value)->format('d-m-Y');
	}

	# Custom departure date raw attribute for faster access
	public function getDepartureDateRawAttribute($value)
	{
		return $this->attributes['departure_date_raw'] = Carbon::parse($this->departure_date)->format('Y-m-d');
	}

	public function getHomecomingDateAttribute($value)
	{
		return Carbon::parse($value)->format('d-m-Y');
	}

	public function getBookableFromDateAttribute($value)
	{
		return Carbon::parse($value)->format('d-m-Y');
	}

	public function getBookableTillDateAttribute($value)
	{
		return Carbon::parse($value)->format('d-m-Y');
	}

	public function getEventDateAttribute($value)
	{
		return Carbon::parse($value)->format('d-m-Y H:i');
	}

	public function getEventDatetimeAttribute($value)
	{
		return Carbon::parse($value)->format('d-m-Y H:i');
	}

	public function getEventDateYmdAttribute($value)
	{
		return Carbon::parse($this->event_date)->format('Y-m-d');
	}

	public function getEventTimeAttribute($value)
	{
		return "JOEHOE!";
	}

	public function getEventDateDmyAttribute($value)
	{
		return Carbon::parse($this->event_date)->format('d-m-Y');
	}

	public function getDeadlineAttribute($value)
	{
		return Carbon::parse($value)->format('d-m-Y');
	}

	public function getExpoAddressAttribute()
	{
		return $this->geo_expo->address ?? null;
	}

	public function getStartAddressAttribute()
	{
		return $this->geo_start->address ?? null;
	}

	public function getFinishAddressAttribute()
	{
		return $this->geo_finish->address ?? null;
	}

	/**
	 * Form Accessors
	 */
	public function formDepartureDateAttribute($value)
	{
		return Carbon::parse($value)->format('Y-m-d');
	}

	public function formHomecomingDateAttribute($value)
	{
		return Carbon::parse($value)->format('Y-m-d');
	}

	public function formBookableFromDateAttribute($value)
	{
		return Carbon::parse($value)->format('Y-m-d');
	}

	public function formBookableTillDateAttribute($value)
	{
		return Carbon::parse($value)->format('Y-m-d');
	}

	public function formEventDateAttribute($value)
	{
		return Carbon::parse($value)->format('Y-m-d');
	}

	public function formDeadlineAttribute($value)
	{
		return Carbon::parse($value)->format('Y-m-d');
	}

	public function formExpoAddressAttribute()
	{
		return $this->geo_expo->address ?? null;
	}

	public function formStartAddressAttribute()
	{
		return $this->geo_start->address ?? null;
	}

	public function formFinishAddressAttribute()
	{
		return $this->geo_finish->address ?? null;
	}

	public function formCoursemapAttribute()
	{
		return $this->images->coursemap ?? null;
	}

	public function formEventTimeAttribute(){
		return $this->event_time;
	}

	/**
	 * Checks
	 */

	public function isInConcept()
	{
		return $this->concept === true;
	}

	public function isOnline()
	{
		return !$this->isInConcept() &&
			$this->offline === false &&
			!is_null($this->creation_method);
	}

	public function isSoldOut()
	{
		return $this->isOnline() &&
			$this->sold_out === true;
	}

	public function isCancelled()
	{
		return $this->isOnline() &&
			$this->cancelled === true;
	}

	public function isSellable()
	{
		return $this->isOnline() &&
			!$this->isSoldOut() &&
			!$this->isCancelled();
	}

	public function isExpired()
	{
		return $this->isOnline() &&
			Carbon::parse($this->deadline)->isPast();
	}

	public function isPreSignUp()
	{
		return $this->isOnline() &&
			$this->pre_sign_up === true;
	}

	public function isBookable()
	{
		return $this->isSellable() &&
			!$this->isExpired() &&
			!$this->isPreSignUp();
	}

	public function isLimited()
	{
		return $this->isBookable() &&
			$this->limited === true;
	}

	public function inSpotlight()
	{
		return $this->isBookable() &&
			$this->spotlight === true;
	}

	/**
	 * Scopes
	 */
	public function scopePublished($query)
	{
		return $query->where('concept', false);
	}

	public function scopeInConcept($query)
	{
		return $query->where('concept', true);
	}

	public function scopeOnline($query)
	{
		return $query->published()->where('offline', false)->whereNotNull('creation_method');
	}

	public function scopeOffline($query)
	{
		return $query->published()->where('offline', true)->whereNotNull('creation_method');
	}

	public function scopeSoldOut($query)
	{
		return $query->online()->where('sold_out', true);
	}

	public function scopeCancelled($query)
	{
		return $query->online()->where('cancelled', true);
	}

	public function scopeSellable($query){
		return $query->online()->where('cancelled', false)->where('sold_out', false);
	}

	public function scopeExpired($query)
	{
		return $query->sellable()->where('deadline', '<=', cpdate(now())->format('Y-m-d'));
	}

	public function scopeNotExpired($query)
	{
		return $query->sellable()->where('deadline', '>', cpdate(now())->format('Y-m-d'));
	}

	public function scopePreSignUp($query)
	{
		return $query->sellable()->where('pre_sign_up', true);
	}

	public function scopeNotPreSignUp($query)
	{
		return $query->sellable()->where('pre_sign_up', false);
	}

	public function scopeBookable($query)
	{
		return $query->notExpired()->notPreSignUp();
	}

	public function scopeLimited($query)
	{
		return $query->bookable()->where('limited', true);
	}

	public function scopeSpotlight($query)
	{
		return $query->bookable()->where('spotlight', true);
	}

	public function scopeWithRaces($query)
	{
		return $query->has('distances')->get();
	}

	public function scopeDeparture($query, $departure_date)
	{
		return $query->where('departure_date', $departure_date)->get();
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
