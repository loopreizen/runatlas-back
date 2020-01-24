<?php

namespace App\Repositories;

use App\File;

class FileRepository
{
	protected $file;

	public function __construct(File $file)
	{
		$this->file = $file;
	}
	
}