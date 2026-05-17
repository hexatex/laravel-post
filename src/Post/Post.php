<?php

namespace Hexatex\LaravelPost\Post;

use Hexatex\LaravelCategory\CategoryItem\CategoryItem;
use Hexatex\LaravelImage\Image\Image;
use Hexatex\LaravelMetadata\Metadata\Metadata;
use Hexatex\LaravelMisc\Model;
use Hexatex\LaravelPost\Post\Contracts\Post as PostContract;
use Hexatex\LaravelSlug\Slug\Slug;
use Hexatex\LaravelTag\TaggedItem\TaggedItem;
use Illuminate\Contracts\Database\Query\Builder;

class Post extends Model implements PostContract
{
    protected $fillable = [
        'title',
        'body',
    ];

    protected $casts = [
        'published' => 'boolean',
        'published_at' => 'datetime',
    ];

    /*
     * Categorizable
     */
    public function categoryItems(): Builder
    {
        return $this->morphMany(CategoryItem::class, 'categorizable');
    }

    /*
     * Imageable
     */
    public function images(): Builder
    {
        return $this->morphToMany(Image::class, 'imageable');
    }

    /*
     * Metadatable
     */
    public function metadata(): Builder
    {
        return $this->belongsTo(Metadata::class);
    }

    /*
     * Sluggable
     */
    /**
     * Get the default slug when none is provided during creation.
     *
     * @return string The default slug value.
     */
    public function getDefaultSlug(): string
    {
        return $this->title;
    }

    public function slug(): Builder
    {
        return $this->morphOne(Slug::class, 'sluggable');
    }

    /*
     * Taggable
     */
    public function taggedItems(): Builder
    {
        return $this->morphMany(TaggedItem::class, 'taggable');
    }

    /*
     * Relationships
     */
    public function author(): Builder
    {
        return $this->morphTo();
    }

    public function mainImage(): Builder
    {
        return $this->belongsTo(Image::class);
    }
}
