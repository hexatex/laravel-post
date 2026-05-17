<?php

namespace Hexatex\LaravelPost\Post\Builders;

use Hexatex\LaravelMetadata\Metadata\Contracts\Metadata;
use Hexatex\LaravelMisc\Contracts\Authenticatable;
use Hexatex\LaravelMisc\Patterns\Builder as BaseBuilder;
use Hexatex\LaravelPost\Post\Contracts\Post;
use Illuminate\Support\Carbon;

class DefaultBuilder extends BaseBuilder implements Builder
{
    public function __construct(array $fill, Post $model)
    {
        $this->fill = $fill;
        $this->model = $model;
    }

    public function forStore(Authenticatable $author, Metadata $metadata): void
    {
        $this->forUpdate();
        $this->associate('author', $author);
        $this->associate('metadata', $metadata);
    }

    public function forUpdate(): void
    {
        $this->fill();
        $this->associateId('mainImage', nullable: true);

        $published = $this->fill['published'] ?? false;

        if (!$this->model->published && $published) {
            $this->model->published_at = Carbon::now();
        }

        if ($this->model->published !== $published) {
            $this->model->published = $published;
        }
    }
}
