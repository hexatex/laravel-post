<?php

namespace Hexatex\LaravelPost\Post\Resources\Web;

use Hexatex\LaravelCategory\CategoryItem\Resources\Web\CategoryItemResource;
use Hexatex\LaravelImage\Image\Resources\Web\ImageResource;
use Hexatex\LaravelMisc\WebAuthenticatableResources;
use Hexatex\LaravelSlug\Slug\Resources\Web\SlugResource;
use Hexatex\LaravelTag\TaggedItem\Resources\Web\TaggedItemResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'published_at' => $this->published_at,
            'title' => $this->title,
            'body' => $this->body,

            /* Categorizable */
            'categoryItems' => CategoryItemResource::collection($this->whenLoaded('categoryItems')),

            /* Imageable */
            'images' => ImageResource::collection($this->whenLoaded('images')),

            /* Sluggable */
            'slug' => new SlugResource($this->whenLoaded('slug')),

            /* Taggable */
            'taggedItems' => TaggedItemResource::collection($this->whenLoaded('taggedItems')),

            /* Relationships */
            'author' => WebAuthenticatableResources::single($this->whenLoaded('author')),
            'mainImage' => new ImageResource($this->whenLoaded('mainImage')),
        ];
    }
}
