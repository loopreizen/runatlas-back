<?php

namespace App;

class File extends Model
{
	public $incrementing = false;

	protected $primaryKey = 'uuid';
	protected $dates = ['created_at', 'updated_at'];

	public function library()
	{
		return $this->belongsTo('App\Library');
	}

	/**
	 * Scopes
	 */

	public function scopeImages($query)
	{
		return $query->where('category', 'img');
	}

	public function scopeSlide($query)
	{
		return $query->where('category', 'img')->where('optimized_for', 'slider');
	}

	public function scopeDocuments($query)
	{
		return $query->where('category', 'doc');
	}
}
