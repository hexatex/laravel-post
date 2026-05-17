<?php

namespace Hexatex\LaravelPost\Post\Contracts;

use Hexatex\LaravelCategory\CategoryItem\Contracts\Categorizable;
use Hexatex\LaravelImage\Image\Contracts\Image;
use Hexatex\LaravelImage\Image\Contracts\Imageable;
use Hexatex\LaravelMetadata\Metadata\Contracts\Metadatable;
use Hexatex\LaravelMisc\Contracts\Model;
use Hexatex\LaravelSlug\Slug\Contracts\Sluggable;
use Hexatex\LaravelTag\TaggedItem\Contracts\Taggable;
use Hexatex\LaravelUser\User\Contracts\User;
use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * @property int $id
 * @property string $title
 * @property string $body
 * @property bool $published
 * @property Carbon|null $published_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * Relationships
 * @property-read Image[]|Collection $images
 * @property-read User|null $author
 * @property-read Image|null $mainImage
 */
interface Post extends Model, Categorizable, Imageable, Metadatable, Sluggable, Taggable
{
    public function author(): Builder;
    public function mainImage(): Builder;
}
