<?php

namespace Hexatex\LaravelPost\Post\Contracts;

use Hexatex\LaravelMisc\Contracts\Authenticatable;
use Hexatex\LaravelService\Contracts\Service;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface PostService extends Service
{
    /**
     * @return Post[]|Collection|LengthAwarePaginator
     */
    public function index(array $filters): Collection|LengthAwarePaginator;
    public function store(array $fill, Authenticatable $author): Post;
    public function update(array $fill, Post $post): void;
    public function destroy(Post $post): void;
}
