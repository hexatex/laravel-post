<?php

namespace Hexatex\LaravelPost\Tests\Feature\Post;

use Hexatex\LaravelCategory\Factories\CategoryFactory;
use Hexatex\LaravelCategory\Factories\CategoryItemFactory;
use Hexatex\LaravelImage\Factories\ImageFactory;
use Hexatex\LaravelMetadata\Factories\MetadataFactory;
use Hexatex\LaravelPost\Factories\PostFactory;
use Hexatex\LaravelPost\Post\Post;
use Hexatex\LaravelPost\Post\Resources\Web\PostResource;
use Hexatex\LaravelPost\Tests\FeatureTestCase;
use Hexatex\LaravelTag\Factories\TagFactory;
use Hexatex\LaravelTag\Factories\TaggedItemFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;

class PostWebApiTest extends FeatureTestCase
{
    use RefreshDatabase;

    public function testGetPost()
    {
        $metadata = MetadataFactory::new()->create();

        $mainImage = ImageFactory::new()->author($this->user)->create();

        $post = PostFactory::new()
            ->metadata($metadata)
            ->mainImage($mainImage)
            ->author($this->user)
            ->publishedAt()
            ->create();

        $categoryMetadata = MetadataFactory::new()->create();
        $category = CategoryFactory::new()->metadata($categoryMetadata)->create();
        $categoryItem = CategoryItemFactory::new()->category($category)->categorizable($post)->create();

        $tag = TagFactory::new()->create();
        $taggedItem = TaggedItemFactory::new()->tag($tag)->taggable($post)->create();

        $response = $this->getJson("api/post/{$post->id}");

        $response->assertSuccessful()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'published_at',
                    'title',
                    'body',

                    'author' => [
                        'id',
                        'morph_class',
                        'name',
                        'created_at',
                    ],
                    'mainImage' => [
                        'id',
                    ],
                    'slug' => [
                        'slug',
                    ],
                    'categoryItems' => [
                        [
                            'category' => [
                                'id',
                            ],
                        ],
                    ],
                    'taggedItems' => [
                        [
                            'tag' => ['id'],
                        ],
                    ],
                ],
            ])->assertJsonFragment([
                'id' => $this->user->id,
                'morph_class' => $this->user->getMorphClass(),
                'name' => $this->user->name,
                'created_at' => $this->user->created_at,
            ])->assertJsonFragment([
                'id' => $post->id,
                'published_at' => $post->published_at,
                'title' => $post->title,
                'body' => $post->body,
            ])
            ->assertJsonMissingPath('data.published')
            ->assertJsonMissingPath('data.created_at')
            ->assertJsonMissingPath('data.updated_at')
            ->assertJsonMissingPath('data.author.email')
            ->assertJsonMissingPath('data.author.updated_at')
            ->assertJsonMissingPath('data.slug.updated_at')
            ->assertJsonMissingPath('data.mainImage.disk')
            ->assertJsonMissingPath('data.categoryItems.0.id')
            ->assertJsonMissingPath('data.categoryItems.0.category.is_hidden')
            ->assertJsonMissingPath('data.taggedItems.0.id')
            ->assertJsonMissingPath('data.taggedItems.0.tag.created_at');
    }
}
