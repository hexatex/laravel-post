<?php

namespace Hexatex\LaravelPost\Post\Requests\Admin;

use Hexatex\LaravelMisc\IndexRequest as BaseIndexRequest;

class IndexRequest extends BaseIndexRequest
{
    protected $maxRowsConfig = 'post.max-rows-per-page';
}
