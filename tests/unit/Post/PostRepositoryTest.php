<?php

namespace Hexatex\LaravelPost\Tests\Unit\Post;

use Hexatex\LaravelMetadata\Metadata\Contracts\Metadata;
use Hexatex\LaravelMisc\Contracts\Authenticatable;
use Hexatex\LaravelPost\Factories\PostFactory;
use Hexatex\LaravelPost\Post\Builders\BuilderFactory;
use Hexatex\LaravelPost\Post\Contracts\Post;
use Hexatex\LaravelPost\Post\Post as ConcretePost;
use Hexatex\LaravelPost\Post\PostRepository;
use Hexatex\LaravelPost\Tests\TestCase;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\LengthAwarePaginator as ConcreteLengthAwarePaginator;
use Illuminate\Support\Collection;
use \Mockery;

class PostRepositoryTest extends TestCase
{
    use RefreshDatabase;

    protected $postRepository;
    protected $builderFactory;

    protected function setUp(): void
    {
        parent::setUp();

        $this->builderFactory = $this->mock(BuilderFactory::class);
        $this->postRepository = $this->getMockBuilder(PostRepository::class)
            ->onlyMethods(['getModel', 'create'])
            ->setConstructorArgs([$this->builderFactory])
            ->getMock();
    }

    public function testIndex_hasRowsPerPage()
    {
        $filters = [
            'title' => 'Test Title',
            'descending' => true,
            'page' => 1,
            'rowsPerPage' => 10,
            'sortBy' => 'created_at',
        ];

        $this->testIndex($filters);
    }

    public function testIndex_nullRowsPerPage()
    {
        $filters = [
            'title' => 'Test Title',
            'descending' => true,
            'page' => 1,
            'rowsPerPage' => null,
            'sortBy' => 'created_at',
        ];

        $this->testIndex($filters);
    }

    public function testIndex_noRowsPerPage()
    {
        $filters = [
            'title' => 'Test Title',
            'descending' => true,
            'page' => 1,
            'sortBy' => 'created_at',
        ];

        $this->testIndex($filters);
    }

    public function testStore()
    {
        // Arrange
        $fill = $this->postFill();
        $post = $this->mockPost();
        $builder = $this->mockPostBuilder();
        $author = Mockery::mock(Authenticatable::class);
        $metadata = Mockery::mock(Metadata::class);

        // Act
        $this->postRepository
            ->expects($this->once())
            ->method('create')
            ->willReturn($post);

        $this->builderFactory
            ->shouldReceive('create')
            ->once()
            ->with($fill, $post)
            ->andReturn($builder);

        $builder
            ->shouldReceive('forStore')
            ->once()
            ->with($author, $metadata)
            ->andReturnNull();

        $post
            ->shouldReceive('save')
            ->once()
            ->with()
            ->andReturnNull();

        $result = $this->postRepository->store($fill, $author, $metadata);

        // Assert
        $this->assertInstanceOf(Post::class, $result);
        $this->assertEquals($post, $result);
    }

    public function testUpdate()
    {
        // Arrange
        $fill = $this->postFill();
        $post = $this->mockPost();
        $builder = $this->mockPostBuilder();

        // Act
        $this->builderFactory
            ->shouldReceive('create')
            ->once()
            ->with($fill, $post)
            ->andReturn($builder);

        $builder
            ->shouldReceive('forUpdate')
            ->once()
            ->with()
            ->andReturnNull();

        $post
            ->shouldReceive('save')
            ->once()
            ->andReturnNull();

        $result = $this->postRepository->update($fill, $post);

        // Assert
        $this->assertNull($result);
    }

    public function testDestroy()
    {
        // Arrange
        $post = $this->mockPost();
        $imagesMorphToMany = Mockery::mock(MorphToMany::class);

        // Act
        $post
            ->shouldReceive('delete')
            ->once()
            ->andReturnNull();

        $post
            ->shouldReceive('images')
            ->once()
            ->andReturn($imagesMorphToMany);

        $imagesMorphToMany
            ->shouldReceive('detach')
            ->once()
            ->andReturnNull();

        $result = $this->postRepository->destroy($post);

        // Assert
        $this->assertNull($result);
    }

    public function testGetModel()
    {
        // Arrange
        $repository = new PostRepository($this->builderFactory);
        $method = $this->getInaccessibleMethod($repository, 'getModel');

        // Act
        $result = $method->invoke($repository);

        // Assert
        $this->assertEquals(ConcretePost::class, $result);
    }

    public function testCreate()
    {
        // Arrange
        $repository = $this->getMockBuilder(PostRepository::class)
            ->onlyMethods(['getModel'])
            ->setConstructorArgs([$this->builderFactory])
            ->getMock();

        $method = $this->getInaccessibleMethod($repository, 'create');

        // Act
        $repository
            ->expects($this->once())
            ->method('getModel')
            ->willReturn(ConcretePost::class);

        $result = $method->invoke($repository);

        // Assert
        $this->assertInstanceOf(Post::class, $result);
    }

    /*
     * Protected Methods
     */
    protected function testIndex(array $filters)
    {
        // Arrange
        $post = $this->mockPost();
        $queryBuilder = $this->mock(\Illuminate\Database\Eloquent\Builder::class);
        $expectedCollection = new Collection([$post]);
        $expectedLengthAwarePaginator = new ConcreteLengthAwarePaginator(
            $expectedCollection,
            $expectedCollection->count(),
            $filters['rowsPerPage'] ?? config('post.default-rows-per-page'),
            $filters['page']
        );

        // Act
        $this->postRepository
            ->expects($this->once())
            ->method('getModel')
            ->willReturn(get_class($post));

        $post
            ->shouldReceive('filter')
            ->once()
            ->with($filters)
            ->andReturn($queryBuilder);

        $queryBuilder
            ->shouldReceive('paginate')
            ->once()
            ->with($filters['rowsPerPage'] ?? config('post.default-rows-per-page'))
            ->andReturn($expectedLengthAwarePaginator);

        $result = $this->postRepository->index($filters);

        // Assert
        $this->assertInstanceOf(LengthAwarePaginator::class, $result);
        $this->assertCount(1, $result);
        $this->assertTrue($result->contains($post));
        $this->assertEquals($post, $result->first());
    }

    protected function mockPost()
    {
        return $this->mock(Post::class);
    }

    protected function mockPostBuilder()
    {
        return $this->mock(\Hexatex\LaravelPost\Post\Builders\Builder::class);
    }

    protected function postFill()
    {
        return PostFactory::new()->make()->toArray();
    }
}
