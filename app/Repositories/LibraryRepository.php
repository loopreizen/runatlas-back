<?php

namespace App\Repositories;

use App\Library;

class LibraryRepository
{
	protected $library;

	public function __construct($model, $key)
	{
		$library = Library::where('model', $model)->where('key', $key)->get();
		$this->library = $library;
	}

	public function all()
	{
		return $this->library->files()->all();
	}
}