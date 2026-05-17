<?php

namespace Hexatex\LaravelPost\Post;

use Hexatex\LaravelCategory\CategoryItem\Contracts\CategoryItemService;
use Hexatex\LaravelMetadata\Metadata\Contracts\MetadataService;
use Hexatex\LaravelMisc\Contracts\Authenticatable;
use Hexatex\LaravelPost\Post\Contracts\Post;
use Hexatex\LaravelPost\Post\Contracts\PostRepository;
use Hexatex\LaravelPost\Post\Contracts\PostService as PostServiceContract;
use Hexatex\LaravelPost\Post\Requests\Admin\IndexRequest;
use Hexatex\LaravelPost\Post\Requests\Admin\PostRequest;
use Hexatex\LaravelService\Service;
use Hexatex\LaravelSlug\Slug\Contracts\SlugService;
use Hexatex\LaravelTag\TaggedItem\Contracts\TaggedItemService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

/**
 * @property PostRepository $repository
 */
class PostService extends Service implements PostServiceContract
{
    public function __construct(
        PostRepository $repository,
        protected CategoryItemService $categoryItemService,
        protected SlugService $slugService,
        protected MetadataService $metadataService,
        protected TaggedItemService $taggedItemService,
    ) {
        $this->repository = $repository;
    }

    /**
     * @see IndexRequest
     * @return Post[]|Collection|LengthAwarePaginator
     */
    public function index(array $filters): Collection|LengthAwarePaginator
    {
        return $this->repository->index($filters);
    }

    /**
     * @see PostRequest
     */
    public function store(array $fill, Authenticatable $author): Post
    {
        $metadata = $this->metadataService->store($fill['metadata'] ?? []);

        $post = $this->repository->store($fill, $author, $metadata);

        $this->categoryItemService->storeUpdateDestroy($fill['categoryItems'] ?? [], $post);

        $this->taggedItemService->storeUpdateDestroy($fill['taggedItems'] ?? [], $post);

        $this->slugService->store($fill['slug'] ?? [], $post);

        return $post;
    }

    /**
     * @see PostRequest
     */
    public function update(array $fill, Post $post): void
    {
        $this->metadataService->update($fill['metadata'] ?? [], $post->metadata);

        $this->repository->update($fill, $post);

        $this->categoryItemService->storeUpdateDestroy($fill['categoryItems'] ?? [], $post);

        $this->taggedItemService->storeUpdateDestroy($fill['taggedItems'] ?? [], $post);

        $post->slug && $this->slugService->update($fill['slug'], $post->slug);
    }

    public function destroy(Post $post): void
    {
        $this->repository->destroy($post);

        $this->metadataService->destroy($post->metadata);

        $this->categoryItemService->storeUpdateDestroy([], $post);

        $this->taggedItemService->storeUpdateDestroy([], $post);

        $post->slug && $this->slugService->destroy($post->slug);
    }
}
