<?php

namespace App\Repositories\Eloquent;

use App\Media;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use App\Repositories\MediaRepositoryInterface;
use Illuminate\Http\Request;

class MediaRepository extends BaseRepository implements MediaRepositoryInterface
{
    /**
     * MediaRepository constructor.
     *
     * @param Media $model
     */
    public function __construct(Media $model)
    {
        parent::__construct($model);
    }

    /**
     * @return Collection
     */
    public function all(): Collection
    {
        return $this->model->all();
    }

    /**
     * @return Model
     */
    public function findOrFail($id): ?Model
    {
        return $this->model->findOrFail($id);
    }

    public function fetchImageList($model, $preset){
        return $this->model->where('model', $model)->where('preset', $preset)->get();
    }

    public function fetchAllImages($model)
    {
        return $this->model->where('model', $model)->get();
    }

    public function update(array $input): Model
    {
        $this->model->update($input);
        return $this->model;
    }

}