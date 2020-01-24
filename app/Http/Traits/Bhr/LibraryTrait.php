<?php 

namespace App\Http\Traits\Bhr;

use App\Library;
use Ramsey\Uuid\Uuid;

trait LibraryTrait
{
	public function createLibrary($model, $name, $key)
	{
		$uuid = Uuid::uuid5(Uuid::NAMESPACE_DNS, $name.$key)->toString();

		$lib = new Library();
		$lib->uuid = $uuid;
		$lib->model = $model;
		$lib->key = $key;
		$saved = $lib->save();

		if ($saved)
			return $uuid;

		return false;
	}

	public function getOrCreateLibrary($model, $name, $key)
	{
		$uuid = Uuid::uuid5(Uuid::NAMESPACE_DNS, $name.$key)->toString();
		if (!Library::find($uuid)) {
			return $this->createLibrary($model, $name, $key);
		}

		return $uuid;
	}
}