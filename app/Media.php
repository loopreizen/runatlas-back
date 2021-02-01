<?php

namespace App;

use Spatie\Searchable\Searchable;
use App\Exceptions\NotImplemented;
use Spatie\Searchable\SearchResult;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\SoftDeletes;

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

    /**
     * Scopes
     */
    public function scopeHeaders($query):? Collection
    {
        return $query->where('type', 'image')->where('preset', 'header')->get();
    }

    public function scopeSquares($query):? Collection
    {
        return $query->where('type', 'image')->where('preset', 'square')->get();
    }

    public function scopeCards($query):? Collection
    {
        return $query->where('type', 'image')->where('preset', 'spotlight-card')->get();
    }

    public function scopeDisplay($query):? Collection
    {
        return $query->where('type', 'image')->where('preset', 'display-card')->get();
    }

    public function scopeMaps($query):? Collection
    {
        return $query->where('type', 'image')->where('preset', 'map')->get();
    }

    public function scopeSlides($query):? Collection
    {
        return $query->where('type', 'image')->where('preset', 'slide')->get();
    }

}
