<?php

namespace Hexatex\LaravelPost\Post;

use Hexatex\LaravelMetadata\Metadata\Contracts\Metadata;
use Hexatex\LaravelMisc\Contracts\Authenticatable;
use Hexatex\LaravelPost\Post\Builders\BuilderFactory;
use Hexatex\LaravelPost\Post\Contracts\Post;
use Hexatex\LaravelPost\Post\Contracts\PostRepository as PostRepositoryContract;
use Hexatex\LaravelPost\Post\Post as ConcretePost;
use Hexatex\LaravelPost\Post\Requests\Admin\IndexRequest;
use Hexatex\LaravelPost\Post\Requests\Admin\PostRequest;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class PostRepository implements PostRepositoryContract
{
    protected $builderFactory;

    public function __construct(BuilderFactory $builderFactory)
    {
        $this->builderFactory = $builderFactory;
    }

    /**
     * @see IndexRequest
     * @return Post[]|Collection|LengthAwarePaginator
     */
    public function index(array $filters): Collection|LengthAwarePaginator
    {
        $rowsPerPage = $filters['rowsPerPage'] ?? config('post.default-rows-per-page');

        return $this->getModel()::filter($filters)->paginate($rowsPerPage);
    }

    /**
     * @see PostRequest
     */
    public function store(array $fill, Authenticatable $author, Metadata $metadata): Post
    {
        $post = $this->create();
        $builder = $this->builderFactory->create($fill, $post);
        $builder->forStore($author, $metadata);
        $post->save();

        return $post;
    }

    /**
     * @see PostRequest
     */
    public function update(array $fill, Post $post): void
    {
        $builder = $this->builderFactory->create($fill, $post);
        $builder->forUpdate();
        $post->save();
    }

    public function destroy(Post $post): void
    {
        $post->images()->detach();
        $post->delete();
    }

    /*
     * Protected Methods
     */
    protected function getModel(): string
    {
        return ConcretePost::class;
    }

    protected function create(): Post
    {
        return new ($this->getModel());
    }
}
