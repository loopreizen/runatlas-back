<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;


interface MediaRepositoryInterface
{
    public function all(): Collection;
    public function findOrFail($id): ?Model;
}