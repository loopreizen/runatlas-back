<?php

namespace App;

use App\Exceptions\NotImplemented;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Searchable\Searchable;
use Spatie\Searchable\SearchResult;

class Media extends Model implements Searchable
{
    use SoftDeletes;
    
    protected $fillable = ['name', 'cleanname', 'type', 'category', 'alt_text'];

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

    public function getSearchResult(): SearchResult
    {
        throw new NotImplemented();
        // return new SearchResult(null);
    }

}
