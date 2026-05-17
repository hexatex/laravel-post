<?php

namespace Hexatex\LaravelPost\Tests\Unit\Post\Builders;

use Hexatex\LaravelMetadata\Metadata\Contracts\Metadata;
use Hexatex\LaravelMisc\Contracts\Authenticatable;
use Hexatex\LaravelMisc\Eloquent\Relations\MorphTo;
use Hexatex\LaravelPost\Factories\PostFactory;
use Hexatex\LaravelPost\Post\Builders\DefaultBuilder;
use Hexatex\LaravelPost\Post\Post;
use Hexatex\LaravelPost\Tests\TestCase;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use \Mockery;

class DefaultBuilderTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();
    }

    public function testForStore()
    {
        $this->testForStoreOrUpdate(
            method: 'forStore',
            fill: $this->getFill(),
            publish: false,
            alreadyPublished: false,
            associateMainImage: false,
        );
    }

    public function testForUpdate_dontPublish_notPublished()
    {
        $this->testForStoreOrUpdate(
            method: 'forUpdate',
            fill: $this->getFill(),
            publish: false,
            alreadyPublished: false,
            associateMainImage: false,
        );
    }

    public function testForUpdate_dontPublish_alreadyPublished()
    {
        $this->testForStoreOrUpdate(
            method: 'forUpdate',
            fill: $this->getFill(),
            publish: false,
            alreadyPublished: true,
            associateMainImage: false,
        );
    }

    public function testForUpdate_publish_notPublished()
    {
        $this->testForStoreOrUpdate(
            method: 'forUpdate',
            fill: $this->getFill(),
            publish: true,
            alreadyPublished: false,
            associateMainImage: false,
        );
    }

    public function testForUpdate_publish_alreadyPublished()
    {
        $this->testForStoreOrUpdate(
            method: 'forUpdate',
            fill: $this->getFill(),
            publish: true,
            alreadyPublished: true,
            associateMainImage: false,
        );
    }

    public function testForUpdate_hasMainImage()
    {
        $this->testForStoreOrUpdate(
            method: 'forUpdate',
            fill: $this->getFill(),
            publish: true,
            alreadyPublished: false,
            associateMainImage: true,
        );
    }

    /*
     * Protected Methods
     */
    protected function testForStoreOrUpdate(
        string $method,
        array $fill,
        bool $publish,
        bool $alreadyPublished,
        bool $associateMainImage,
    ) {
        // Arrange
        $author = Mockery::mock(Authenticatable::class);
        $authorMorphTo = Mockery::mock(MorphTo::class);

        $metadata = Mockery::mock(Metadata::class);
        $metadataBelongsTo = Mockery::mock(BelongsTo::class);

        $fill = $this->getFill();
        $fill['published'] = $publish;

        if ($associateMainImage) {
            $fill['mainImage']['id'] = 'test-id';
        }

        $post = $alreadyPublished ? $this->mockPost(Carbon::yesterday()) : $this->mockPost();

        $mainImageBelongsTo = Mockery::mock(BelongsTo::class);


        $builder = $this->createDefaultBuilder($fill, $post);

        // Act
        $post
            ->shouldReceive('mainImage')
            ->once()
            ->andReturn($mainImageBelongsTo);

        $mainImageBelongsTo
            ->shouldReceive('associate')
            ->with($fill['mainImage']['id'] ?? null)
            ->once()
            ->andReturn($post);

        if ($method === 'forStore') {
            $post
                ->shouldReceive('author')
                ->once()
                ->andReturn($authorMorphTo);

            $authorMorphTo
                ->shouldReceive('associate')
                ->once()
                ->with($author);

            $post
                ->shouldReceive('metadata')
                ->once()
                ->andReturn($metadataBelongsTo);

            $metadataBelongsTo
                ->shouldReceive('associate')
                ->once()
                ->with($metadata);
        }

        $result = $method === 'forStore'
            ? $builder->forStore($author, $metadata)
            : $builder->{$method}();

        // Assert
        $this->assertNull($result);

        $assertedPublishedAt = false;

        if ($publish) {
            $this->assertTrue($post->published);
        } else {
            $this->assertFalse($post->published);
        }

        if ($publish && $alreadyPublished) {
            $this->assertNotEquals(Carbon::today()->format('Y-m-d'), $post->published_at->format('Y-m-d'));
            $assertedPublishedAt = true;
        }

        if ($publish && !$alreadyPublished) {
            $this->assertEquals(Carbon::today()->format('Y-m-d'), $post->published_at->format('Y-m-d'));
            $assertedPublishedAt = true;
        }

        if (!$publish && $alreadyPublished) {
            $this->assertNotEquals(Carbon::today()->format('Y-m-d'), $post->published_at->format('Y-m-d'));
            $this->assertNotNull($post->published_at);
            $assertedPublishedAt = true;
        }

        if (!$publish && !$alreadyPublished) {
            $this->assertNull($post->published_at);
            $assertedPublishedAt = true;
        }

        $this->assertTrue($assertedPublishedAt);
    }

    protected function createDefaultBuilder(array $fill, Post $post)
    {
        return new DefaultBuilder($fill, $post);
    }

    protected function getFill()
    {
        return PostFactory::new()->make()->toArray();
    }

    protected function mockPost(?Carbon $publishedAt = null)
    {
        $post = $publishedAt
            ? PostFactory::new()->publishedAt($publishedAt)->make()
            : PostFactory::new()->make();

        return Mockery::mock($post);
    }
}
