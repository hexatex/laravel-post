<?php

namespace Hexatex\LaravelPost\Post\Contracts;

use Hexatex\LaravelMetadata\Metadata\Contracts\Metadata;
use Hexatex\LaravelMisc\Contracts\Authenticatable;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface PostRepository
{
    /**
     * @return Post[]|Collection|LengthAwarePaginator
     */
    public function index(array $filters): Collection|LengthAwarePaginator;
    public function store(array $fill, Authenticatable $author, Metadata $metadata): Post;
    public function update(array $fill, Post $post): void;
    public function destroy(Post $post): void;
}
