<?php

namespace Hexatex\LaravelPost\Post\Builders;

use Hexatex\LaravelMetadata\Metadata\Contracts\Metadata;
use Hexatex\LaravelMisc\Contracts\Authenticatable;
use Hexatex\LaravelPost\Post\Contracts\Post;

interface Builder
{
    public function __construct(array $fill, Post $model);
    public function forStore(Authenticatable $author, Metadata $metadata): void;
    public function forUpdate(): void;
}
