<?php

namespace Hexatex\LaravelPost\Factories;

use Hexatex\LaravelImage\Image\Contracts\Image;
use Hexatex\LaravelMetadata\Metadata\Contracts\Metadata;
use Hexatex\LaravelMisc\Contracts\Authenticatable;
use Hexatex\LaravelPost\Post\Post;
use Hexatex\LaravelSlug\Slug\Contracts\Slug;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class PostFactory extends Factory
{
    protected $model = Post::class;

    public function definition()
    {
        return [
            'title' => $this->faker->sentence,
            'body' => $this->faker->paragraph,
            'published' => false,
        ];
    }

    /*
     * States
     */
    public function author(Authenticatable $author)
    {
        return $this->afterMaking(function (Post $post) use ($author) {
            $post->author()->associate($author);
        });
    }

    public function publishedAt(?Carbon $publishedAt = null)
    {
        return $this->state(function (array $attributes) use ($publishedAt) {
            return [
                'published' => true,
                'published_at' => $publishedAt ?? Carbon::yesterday(),
            ];
        });
    }

    public function mainImage(?Image $image)
    {
        return $this->afterMaking(function (Post $post) use ($image) {
            $post->mainImage()->associate($image);
        });
    }

    public function slug(Slug $slug)
    {
        return $this->afterMaking(function (Post $post) use ($slug) {
            $post->slug()->associate($slug);
        });
    }

    public function metadata(Metadata $metadata)
    {
        return $this->afterMaking(function (Post $post) use ($metadata) {
            $post->metadata()->associate($metadata);
        });
    }
}
