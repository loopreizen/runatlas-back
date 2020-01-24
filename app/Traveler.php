<?php

namespace App;

use Carbon\Carbon;
use Collective\Html\Eloquent\FormAccessible;

class Traveler extends Model
{
	use FormAccessible;

	public $incrementing = false;

	protected $table = 'travelers';

	protected $primaryKey = 'uuid';
	protected $dates = ['date_of_birth', 'created_at', 'updated_at'];
	protected $casts = [
		'leader' => 'boolean',
		'runner' => 'boolean',
		'child' => 'boolean',
		'insurance' => 'object',
		'extras' => 'object',
		'bibs' => 'object',
		'total_amoutn' => 'double',
	];

	protected $append = ['age','distance','travel','cancellation'];

	// public function getRouteKeyName()
	// {
	// 	return 'code';
	// }

	/**
	 * Relations
	 */
	public function booking()
	{
		return $this->belongsTo('App\Booking');
	}

	/**
	 * Mutators
	 */

	public function getDateOfBirthAttribute($value)
	{
		return Carbon::parse($value)->format('d-m-Y');
	}

	public function getAgeAttribute()
	{
		$date_of_birth = Carbon::parse($this->date_of_birth);
		return Carbon::now()->diffInYears($date_of_birth);
	}

	/**
	 * Accessors
	 */

	public function getFullNameAttribute()
	{
		return "{$this->title}. {$this->first_name} {$this->last_name}";
	}

	public function getDistanceAttribute()
	{
		return $this->bibs->distance;
	}

	public function getTravelAttribute()
	{
		if (insurance_property($this->insurance,'travel'))
			return $this->insurance->travel;

		return false;
	}

	public function getCancellationAttribute()
	{
		if (insurance_property($this->insurance,'cancellation'))
			return $this->insurance->cancellation;

		return false;
	}

	/**
	 * Form Accessors
	 */
	public function formDateOfBirthAttribute($value)
	{
		return Carbon::parse($value)->format('Y-m-d');
	}

	public function formRunnerAttribute($value)
	{
		return $value;
	}

	public function formDistanceAttribute()
	{
		if (!is_null($this->bibs))
			return $this->bibs->distance;

		return false;
	}

	public function formTravelAttribute()
	{
		if (insurance_property($this->insurance,'travel'))
			return $this->insurance->travel;

		return false;
	}

	public function formCancellationAttribute()
	{
		if (insurance_property($this->insurance,'cancellation'))
			return $this->insurance->cancellation;

		return false;
	}

	/**
	 * Scopes
	 */

	public function scopeLeader($query)
	{
		return $query->where('leader', true);
	}

	/**
	 * Custom methods
	 */

	public function is_leader()
	{
		return $this->leader;
	}
}
