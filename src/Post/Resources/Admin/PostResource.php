<?php

namespace Hexatex\LaravelPost\Post\Resources\Admin;

use Hexatex\LaravelCategory\CategoryItem\Resources\Admin\CategoryItemResource;
use Hexatex\LaravelImage\Image\Resources\Admin\ImageResource;
use Hexatex\LaravelMetadata\Metadata\Resources\Admin\MetadataResource;
use Hexatex\LaravelMisc\AdminAuthenticatableResources;
use Hexatex\LaravelSlug\Slug\Resources\Admin\SlugResource;
use Hexatex\LaravelTag\TaggedItem\Resources\Admin\TaggedItemResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'published' => $this->published,
            'published_at' => $this->published_at,
            'title' => $this->title,
            'body' => $this->body,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            /* Categorizable */
            'categoryItems' => CategoryItemResource::collection($this->whenLoaded('categoryItems')),

            /* Imageable */
            'images' => ImageResource::collection($this->whenLoaded('images')),

            /* Metadatable */
            'metadata' => new MetadataResource($this->whenLoaded('metadata')),

            /* Sluggable */
            'slug' => new SlugResource($this->whenLoaded('slug')),

            /* Taggable */
            'taggedItems' => TaggedItemResource::collection($this->whenLoaded('taggedItems')),

            /* Relationships */
            'author' => AdminAuthenticatableResources::single($this->whenLoaded('author')),
            'mainImage' => new ImageResource($this->whenLoaded('mainImage')),
        ];
    }
}
