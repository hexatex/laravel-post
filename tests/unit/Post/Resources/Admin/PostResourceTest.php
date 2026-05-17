<?php

namespace Hexatex\LaravelPost\Tests\Unit\Post\Resources\Admin;

use Hexatex\LaravelCategory\CategoryItem\Resources\Admin\CategoryItemResource;
use Hexatex\LaravelCategory\Factories\CategoryItemFactory;
use Hexatex\LaravelImage\Factories\ImageFactory;
use Hexatex\LaravelImage\Image\Resources\Admin\ImageResource;
use Hexatex\LaravelMetadata\Factories\MetadataFactory;
use Hexatex\LaravelMetadata\Metadata\Resources\Admin\MetadataResource;
use Hexatex\LaravelMisc\Contracts\Authenticatable;
use Hexatex\LaravelPost\Factories\PostFactory;
use Hexatex\LaravelPost\Factories\PostItemFactory;
use Hexatex\LaravelPost\PostItem\PostItem;
use Hexatex\LaravelPost\PostItem\Resources\Admin\PostItemResource;
use Hexatex\LaravelPost\Post\Post;
use Hexatex\LaravelPost\Post\Resources\Admin\PostResource;
use Hexatex\LaravelPost\Tests\TestCase;
use Hexatex\LaravelSlug\Factories\SlugFactory;
use Hexatex\LaravelSlug\Slug\Resources\Admin\SlugResource;
use Hexatex\LaravelTag\Factories\TaggedItemFactory;
use Hexatex\LaravelTag\TaggedItem\Resources\Admin\TaggedItemResource;
use Hexatex\LaravelUser\Factories\UserFactory;
use Hexatex\LaravelUser\User\Resources\Admin\UserResource;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use \Mockery;

class PostResourceTest extends TestCase
{
    use RefreshDatabase;

    public function testPostResource()
    {
        // Arrange
        $author = UserFactory::new()->make();
        $author->id = 12345;

        $post = PostFactory::new()->author($author)->publishedAt(Carbon::yesterday())->make();
        $post->id = 12345;
        $post->created_at = Carbon::yesterday();
        $post->updated_at = Carbon::now();

        $mainImage = ImageFactory::new()->make();
        $post->setRelation('mainImage', $mainImage);

        $images = new Collection($mainImage);
        $post->setRelation('images', $images);

        $categoryItems = collect([CategoryItemFactory::new()->make()]);
        $post->setRelation('categoryItems', $categoryItems);

        $taggedItems = collect([TaggedItemFactory::new()->make()]);
        $post->setRelation('taggedItems', $taggedItems);

        $slug = SlugFactory::new()->make();
        $post->setRelation('slug', $slug);

        $metadata = MetadataFactory::new()->make();
        $post->setRelation('metadata', $metadata);

        $resource = new PostResource($post);

        // Act
        $data = $resource->toArray(request());

        // Assert
        $this->assertEquals([
            'id' => $post->id,
            'published' => $post->published,
            'published_at' => $post->published_at,
            'title' => $post->title,
            'body' => $post->body,
            'created_at' => $post->created_at,
            'updated_at' => $post->updated_at,

            /* Categorizable */
            'categoryItems' => CategoryItemResource::collection($categoryItems),

            /* Imageable */
            'images' => ImageResource::collection($images),

            /* Metadatable */
            'metadata' => new MetadataResource($metadata),

            /* Sluggable */
            'slug' => new SlugResource($slug),

            /* Taggable */
            'taggedItems' => TaggedItemResource::collection($taggedItems),

            /* Relationships */
            'author' => new UserResource($author),
            'mainImage' => new ImageResource($mainImage),
        ], $data);
    }
}
