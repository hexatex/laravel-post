<?php

namespace Hexatex\LaravelPost\Post\Builders;

use Hexatex\LaravelPost\Post\Contracts\Post;

interface BuilderFactory
{
    public function create(array $fill, Post $post): Builder;
}
