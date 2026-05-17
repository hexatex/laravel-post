<?php

namespace Hexatex\LaravelPost\Tests\Unit\Post;

use Hexatex\LaravelCategory\CategoryItem\Contracts\CategoryItemService;
use Hexatex\LaravelMetadata\Factories\MetadataFactory;
use Hexatex\LaravelMetadata\Metadata\Contracts\Metadata;
use Hexatex\LaravelMetadata\Metadata\Contracts\MetadataService;
use Hexatex\LaravelMisc\Contracts\Authenticatable;
use Hexatex\LaravelPost\Factories\PostFactory;
use Hexatex\LaravelPost\Post\Contracts\Post;
use Hexatex\LaravelPost\Post\Contracts\PostRepository;
use Hexatex\LaravelPost\Post\PostService;
use Hexatex\LaravelPost\Tests\TestCase;
use Hexatex\LaravelSlug\Factories\SlugFactory;
use Hexatex\LaravelSlug\Slug\Contracts\SlugService;
use Hexatex\LaravelTag\TaggedItem\Contracts\TaggedItemService;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use \Mockery;

class PostServiceTest extends TestCase
{
    protected $postRepository;
    protected $postService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->postRepository = $this->mock(PostRepository::class);

        $this->categoryItemService = $this->mock(CategoryItemService::class);
        $this->slugService = $this->mock(SlugService::class);
        $this->metadataService = $this->mock(MetadataService::class);
        $this->taggedItemService = $this->mock(TaggedItemService::class);

        $this->postService = new PostService(
            $this->postRepository,
            $this->categoryItemService,
            $this->slugService,
            $this->metadataService,
            $this->taggedItemService,
        );
    }

    public function testIndex()
    {
        // Arrange
        $filters = [
            'descending' => true,
            'page' => 1,
            'rowsPerPage' => 10,
            'sortBy' => 'created_at',
        ];

        $post = $this->mockPost();
        $collection = new Collection([$post]);

        // Act
        $this->postRepository
            ->shouldReceive('index')
            ->once()
            ->with($filters)
            ->andReturn($collection);

        $result = $this->postService->index($filters);

        // Assert
        $this->assertInstanceOf(Collection::class, $result);
        $this->assertCount(1, $result);
        $this->assertTrue($result->contains($post));
        $this->assertEquals($post, $result->first());
    }

    public function testStore()
    {
        // Arrange
        $fill = [
            'title' => 'test-title',
            'body' => 'test-body',
            'metadata' => ['test' => 'test-value'],
            'slug' => ['test' => 'test-value'],
            'categoryItems' => [['test' => 'test-value']],
            'taggedItems' => [['test' => 'test-value']],
        ];
        $post = $this->mockPost();
        $author = Mockery::mock(Authenticatable::class);
        $metadata = Mockery::mock(Metadata::class);

        // Act
        $this->metadataService
            ->shouldReceive('store')
            ->once()
            ->with($fill['metadata'])
            ->andReturn($metadata);

        $this->postRepository
            ->shouldReceive('store')
            ->once()
            ->with($fill, $author, $metadata)
            ->andReturn($post);

        $this->categoryItemService
            ->shouldReceive('storeUpdateDestroy')
            ->once()
            ->with($fill['categoryItems'], $post);

        $this->taggedItemService
            ->shouldReceive('storeUpdateDestroy')
            ->once()
            ->with($fill['taggedItems'], $post);

        $this->slugService
            ->shouldReceive('store')
            ->once()
            ->with($fill['slug'], $post);

        $result = $this->postService->store($fill, $author);

        // Assert
        $this->assertInstanceOf(Post::class, $result);
        $this->assertEquals($post, $result);
    }

    public function testUpdate()
    {
        // Arrange
        $fill = [
            'title' => 'test-title',
            'body' => 'test-body',
            'metadata' => ['test' => 'test-value'],
            'slug' => ['test' => 'test-value'],
            'categoryItems' => [['test' => 'test-value']],
            'taggedItems' => [['test' => 'test-value']],
        ];
        $post = $this->mockPost();

        // Act
        $this->metadataService
            ->shouldReceive('update')
            ->once()
            ->with($fill['metadata'], $post->metadata);

        $this->postRepository
            ->shouldReceive('update')
            ->once()
            ->with($fill, $post);

        $this->categoryItemService
            ->shouldReceive('storeUpdateDestroy')
            ->once()
            ->with($fill['categoryItems'], $post);

        $this->taggedItemService
            ->shouldReceive('storeUpdateDestroy')
            ->once()
            ->with($fill['taggedItems'], $post);

        $this->slugService
            ->shouldReceive('update')
            ->once()
            ->with($fill['slug'], $post->slug);

        $result = $this->postService->update($fill, $post);

        // Assert
        $this->assertNull($result);
    }

    public function testDestroy()
    {
        // Arrange
        $post = $this->mockPost();

        // Act
        $this->postRepository
            ->shouldReceive('destroy')
            ->once()
            ->with($post);

        $this->metadataService
            ->shouldReceive('destroy')
            ->once()
            ->with($post->metadata);

        $this->categoryItemService
            ->shouldReceive('storeUpdateDestroy')
            ->once()
            ->with([], $post);

        $this->taggedItemService
            ->shouldReceive('storeUpdateDestroy')
            ->once()
            ->with([], $post);

        $this->slugService
            ->shouldReceive('destroy')
            ->once()
            ->with($post->slug);

        $result = $this->postService->destroy($post);

        // Assert
        $this->assertNull($result);
    }

    protected function mockPost()
    {
        $post = PostFactory::new()->make();

        $metadata = MetadataFactory::new()->make();
        $post->setRelation('metadata', $metadata);

        $slug = SlugFactory::new()->make();
        $post->setRelation('slug', $slug);

        return Mockery::mock($post);
    }
}
