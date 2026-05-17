<?php

namespace Hexatex\LaravelPost\Post\Builders;

use Hexatex\LaravelPost\Post\Contracts\Post;

class DefaultBuilderFactory implements BuilderFactory
{
    public function create(array $fill, Post $post): Builder
    {
        return new DefaultBuilder($fill, $post);
    }
}
