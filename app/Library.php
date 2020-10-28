<?php

namespace App;

class Library extends Model
{
	public $incrementing = false;

	protected $primaryKey = 'uuid';
	protected $dates = ['created_at', 'updated_at'];

	public function of()
	{
		return $this->belongsTo($this->model, 'key');
	}

	public function files()
	{
		return $this->hasMany('App\File');
	}

	public function images()
	{
		return $this->hasMany('App\File')->where('category', 'img');
	}
}
