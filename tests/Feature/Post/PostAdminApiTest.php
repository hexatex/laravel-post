<?php

namespace Hexatex\LaravelPost\Tests\Feature\Post;

use Hexatex\LaravelCategory\Factories\CategoryFactory;
use Hexatex\LaravelCategory\Factories\CategoryItemFactory;
use Hexatex\LaravelImage\Factories\ImageFactory;
use Hexatex\LaravelMetadata\Factories\MetadataFactory;
use Hexatex\LaravelPost\Factories\PostFactory;
use Hexatex\LaravelPost\Post\Post;
use Hexatex\LaravelPost\Post\Resources\Admin\PostResource;
use Hexatex\LaravelPost\Tests\FeatureTestCase;
use Hexatex\LaravelSlug\Factories\SlugFactory;
use Hexatex\LaravelTag\Factories\TagFactory;
use Hexatex\LaravelTag\Factories\TaggedItemFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use \Str;

class PostAdminApiTest extends FeatureTestCase
{
    use RefreshDatabase;

    public function testGetPost()
    {
        $metadata = MetadataFactory::new()->create();

        $post = PostFactory::new()
            ->metadata($metadata)
            ->author($this->user)
            ->publishedAt()
            ->create();

        $categoryMetadata = MetadataFactory::new()->create();

        $category = CategoryFactory::new()->metadata($categoryMetadata)->create();
        $categoryItem = CategoryItemFactory::new()->category($category)->categorizable($post)->create();

        $tag = TagFactory::new()->create();
        $taggedItem = TaggedItemFactory::new()->tag($tag)->taggable($post)->create();

        $response = $this->getJson("admin/api/post/{$post->id}");

        $response->assertSuccessful()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'published',
                    'published_at',
                    'title',
                    'body',
                    'created_at',
                    'updated_at',

                    'author' => [
                        'id',
                        'morph_class',
                        'name',
                        'email',
                        'created_at',
                        'updated_at',
                    ],
                    'categoryItems' => [
                        [
                            'id',
                            'category' => [
                                'id',
                                'is_hidden',
                            ],
                        ],
                    ],
                    'taggedItems' => [
                        [
                            'id',
                            'tag' => [
                                'id',
                                'created_at',
                            ],
                        ],
                    ],
                ],
            ])->assertJsonFragment([
                'id' => $this->user->id,
                'morph_class' => $this->user->getMorphClass(),
                'name' => $this->user->name,
                'email' => $this->user->email,
                'created_at' => $this->user->created_at,
                'updated_at' => $this->user->updated_at,
            ])->assertJsonFragment([
                'id' => $post->id,
                'published' => $post->published,
                'published_at' => $post->published_at,
                'title' => $post->title,
                'body' => $post->body,
                'created_at' => $post->created_at,
                'updated_at' => $post->updated_at,
            ])->assertJsonFragment([
                'id' => $categoryItem->id,
            ])->assertJsonFragment([
                'id' => $category->id,
                'is_hidden' => $category->is_hidden,
            ]);
    }

    public function testStorePost(bool $hasImage = true, bool $nullSlug = false)
    {
        $mainImage = $hasImage
            ? ImageFactory::new()->author($this->user)->create()
            : null;

        $metadata = MetadataFactory::new()->make();

        $fillPost = PostFactory::new()->metadata($metadata)->mainImage($mainImage)->make();

        $categoryMetadata = MetadataFactory::new()->create();

        $category = CategoryFactory::new()->metadata($categoryMetadata)->create();
        $categoryItem = CategoryItemFactory::new()->category($category)->make();
        $fillPost->setRelation('categoryItems', collect([$categoryItem]));

        $tag = TagFactory::new()->create();
        $taggedItem = TaggedItemFactory::new()->tag($tag)->make();
        $fillPost->setRelation('taggedItems', collect([$taggedItem]));

        $fill = $this->resourceToArray(new PostResource($fillPost));
        $fill['slug']['slug'] = $nullSlug ? null : 'test slug';

        $response = $this->postJson("admin/api/post", $fill);

        $response->assertSuccessful()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'published',
                    'published_at',
                    'title',
                    'body',
                    'created_at',
                    'updated_at',

                    'author' => [
                        'id',
                        'morph_class',
                        'name',
                        'created_at',
                    ],
                    'categoryItems' => [
                        [
                            'id',
                            'category' => [
                                'id',
                                'is_hidden',
                            ],
                        ],
                    ],
                    'metadata' => [
                        'id',
                        'created_at',
                        'updated_at',
                    ],
                    'slug' => [
                        'id',
                        'created_at',
                        'updated_at',
                    ],
                    'taggedItems' => [
                        [
                            'id',
                            'tag' => [
                                'id',
                                'updated_at',
                            ],
                        ],
                    ],
                ],
            ])->assertJsonFragment([
                'id' => $this->user->id,
                'morph_class' => $this->user->getMorphClass(),
                'name' => $this->user->name,
                'created_at' => $this->user->created_at,
            ])->assertJsonFragment([
                'published' => $fill['published'],
                'published_at' => $fill['published_at'],
                'title' => $fill['title'],
                'body' => $fill['body'],
            ])->assertJsonFragment([
                'id' => $category->id,
                'is_hidden' => $category->is_hidden,
            ])->assertJsonFragment([
                'page_title' => $metadata->page_title,
                'description' => $metadata->description,
                'keywords' => $metadata->keywords,
                'author' => $metadata->author,
                'copyright' => $metadata->copyright,
            ])->assertJsonFragment([
                'id' => $tag->id,
                'name' => $tag->name,
                'slug' => $tag->slug,
                'description' => $tag->description,
                'created_at' => $tag->created_at,
                'updated_at' => $tag->updated_at,
            ])->assertJsonFragment([
                'slug' => $nullSlug ? Str::slug($fill['title']) : 'test-slug',
            ]);

        if ($hasImage) {
            $response->assertSuccessful()
                ->assertJsonStructure([
                    'data' => [
                        'mainImage' => [
                            'id',
                            'alt',
                            'disk',
                            'original_filename',
                            'created_at',
                            'updated_at',

                            /* Accessors & Mutators */
                            'url',
                            'thumbnail_url',
                        ],
                    ],
                ])->assertJsonFragment([
                    'id' => $mainImage->id,
                    'alt' => $mainImage->alt,
                    'disk' => $mainImage->disk,
                    'original_filename' => $mainImage->original_filename,
                    'created_at' => $mainImage->created_at,
                    'updated_at' => $mainImage->updated_at,

                    /* Accessors & Mutators */
                    'url' => $mainImage->url,
                    'thumbnail_url' => $mainImage->thumbnail_url,
                ]);
        }
    }

    public function testStorePost_noImage()
    {
        $this->testStorePost(hasImage: false);
    }

    public function testStorePost_nullSlug()
    {
        $this->testStorePost(nullSlug: true);
    }

    public function testUpdatePost(bool $hasImage = true, bool $publish = false, bool $nullSlug = false)
    {
        $metadata = MetadataFactory::new()->create();

        $post = PostFactory::new()
            ->metadata($metadata)
            ->author($this->user)
            ->create();

        $slug = SlugFactory::new()->sluggable($post)->create();

        $categoryDestroyMetadata = MetadataFactory::new()->create();
        $categoryDestroy = CategoryFactory::new()->metadata($categoryDestroyMetadata)->create(); // for CategoryItem to be destroyed
        $categoryItemDestroy = CategoryItemFactory::new()->category($categoryDestroy)->categorizable($post)->create();

        $tagDestroy = TagFactory::new()->create();
        $taggedItemDestroy = TaggedItemFactory::new()->tag($tagDestroy)->taggable($post)->create();

        $categoryUpdateMetadata = MetadataFactory::new()->create();
        $categoryUpdate = CategoryFactory::new()->metadata($categoryUpdateMetadata)->create();
        $categoryItemUpdate = CategoryItemFactory::new()->category($categoryUpdate)->categorizable($post)->create();

        $tagUpdate = TagFactory::new()->create();
        $taggedItemUpdate = TaggedItemFactory::new()->tag($tagUpdate)->taggable($post)->create();
        $taggedItemUpdate->unsetRelation('taggable');

        $mainImage = $hasImage
            ? ImageFactory::new()->author($this->user)->create()
            : null;

        $fillMetadata = MetadataFactory::new()->make();
        $fillMetadata->id = 12345;
        $fillPost = PostFactory::new()->mainImage($mainImage)->metadata($fillMetadata)->make();

        $categoryStoreMetadata = MetadataFactory::new()->create();
        $categoryStore = CategoryFactory::new()->metadata($categoryStoreMetadata)->create();
        $categoryItemStore = CategoryItemFactory::new()->category($categoryStore)->make();
        $fillPost->setRelation('categoryItems', collect([$categoryItemStore, $categoryItemUpdate]));

        $tagStore = TagFactory::new()->create();
        $taggedItemStore = TaggedItemFactory::new()->tag($tagStore)->make();
        $fillPost->setRelation('taggedItems', collect([$taggedItemStore, $taggedItemUpdate]));

        $fill = $this->resourceToArray(new PostResource($fillPost));
        $fill['published'] = $publish;
        $fill['slug']['slug'] = $nullSlug ? null : 'test update slug';

        $response = $this->putJson("admin/api/post/{$post->id}", $fill);

        $response->assertSuccessful()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'published',
                    'published_at',
                    'title',
                    'body',
                    'created_at',
                    'updated_at',

                    'author' => [
                        'id',
                        'morph_class',
                        'name',
                        'created_at',
                    ],

                    'categoryItems' => [
                        [
                            'id',
                            'category' => [
                                'id',
                                'is_hidden',
                            ],
                        ], [
                            'id',
                            'category' => [
                                'id',
                                'is_hidden',
                            ],
                        ],
                    ],
                    'metadata' => [
                        'id',
                        'created_at',
                        'updated_at',
                    ],
                    'slug' => [
                        'id',
                        'created_at',
                        'updated_at',
                    ],
                    'taggedItems' => [
                        [
                            'id',
                            'tag' => ['id'],
                        ], [
                            'id',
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
                'published' => $fill['published'],
                'title' => $fill['title'],
                'body' => $fill['body'],
            ])->assertJsonFragment([
                'id' => $categoryStore->id,
            ])->assertJsonFragment([
                'id' => $categoryUpdate->id,
            ])->assertJsonFragment([
                'page_title' => $fillMetadata->page_title,
                'description' => $fillMetadata->description,
                'keywords' => $fillMetadata->keywords,
                'author' => $fillMetadata->author,
                'copyright' => $fillMetadata->copyright,
            ])->assertJsonFragment([
                'id' => $tagStore->id,
            ])->assertJsonFragment([
                'id' => $tagUpdate->id,
            ])->assertJsonFragment([
                'slug' => $nullSlug ? Str::slug($fill['title']) : 'test-update-slug',
            ]);

        $this->assertDatabaseMissing('tagged_items', ['id' => $taggedItemDestroy->id]);
        $this->assertDatabaseMissing('category_items', ['id' => $categoryItemDestroy->id]);

        $data = $response->getData()->data;

        if (!$publish) {
            $response->assertJsonFragment(['published_at' => null]);
        } else {
            $publishedAt = Carbon::create($data->published_at)->format('Y-m-d');
            $this->assertEquals(Carbon::now()->format('Y-m-d'), $publishedAt);
        }

        if ($hasImage) {
            $response->assertSuccessful()
                ->assertJsonStructure([
                    'data' => [
                        'mainImage' => [
                            'id',
                            'alt',
                            'disk',
                            'original_filename',
                            'created_at',
                            'updated_at',

                            /* Accessors & Mutators */
                            'url',
                            'thumbnail_url',
                        ],
                    ],
                ])->assertJsonFragment([
                    'id' => $mainImage->id,
                    'alt' => $mainImage->alt,
                    'disk' => $mainImage->disk,
                    'original_filename' => $mainImage->original_filename,
                    'created_at' => $mainImage->created_at,
                    'updated_at' => $mainImage->updated_at,

                    /* Accessors & Mutators */
                    'url' => $mainImage->url,
                    'thumbnail_url' => $mainImage->thumbnail_url,
                ]);
        }
    }

    public function testUpdatePost_noImage()
    {
        $this->testUpdatePost(hasImage: false);
    }

    public function testUpdatePost_nullSlug()
    {
        $this->testUpdatePost(nullSlug: true);
    }

    public function testUpdatePost_publish()
    {
        $this->testUpdatePost(publish: true);
    }

    public function testDestroyPost()
    {
        $metadata = MetadataFactory::new()->create();

        $image = ImageFactory::new()->author($this->user)->create();

        $post = PostFactory::new()
            ->metadata($metadata)
            ->author($this->user)
            ->create();

        $slug = SlugFactory::new()->sluggable($post)->create();

        $categoryMetadata = MetadataFactory::new()->create();
        $categoryDestroy = CategoryFactory::new()->metadata($categoryMetadata)->create(); // for CategoryItem to be destroyed
        $categoryItemDestroy = CategoryItemFactory::new()->category($categoryDestroy)->categorizable($post)->create();

        $tagDestroy = TagFactory::new()->create();
        $taggedItemDestroy = TaggedItemFactory::new()->tag($tagDestroy)->taggable($post)->create();

        $post->images()->attach($image);

        $response = $this->deleteJson("admin/api/post/{$post->id}");

        $response->assertSuccessful()->assertJsonStructure([]);

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
        $this->assertDatabaseMissing('metadata', ['id' => $metadata->id]);
        $this->assertDatabaseMissing('slugs', ['id' => $slug->id]);
        $this->assertDatabaseMissing('category_items', ['id' => $categoryItemDestroy->id]);
        $this->assertDatabaseMissing('tagged_items', ['id' => $taggedItemDestroy->id]);
        $this->assertDatabaseMissing('imageables', [
            'imageable_id' => $post->id,
            'imageable_type' => $post->getMorphClass(),
            'image_id' => $image->id,
        ]);
    }
}
