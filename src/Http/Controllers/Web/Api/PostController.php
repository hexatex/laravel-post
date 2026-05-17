<?php

namespace Hexatex\LaravelPost\Http\Controllers\Web\Api;

use Hexatex\LaravelMisc\Controller;
use Hexatex\LaravelPost\Post\Contracts\Post;
use Hexatex\LaravelPost\Post\Contracts\PostService;
use Hexatex\LaravelPost\Post\Requests\Web\IndexRequest;
use Hexatex\LaravelPost\Post\Resources\Web\PostResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PostController extends Controller
{
    protected $indexLoad = ['author', 'mainImag', 'slug'];
    protected $load = [
        'author',
        'categoryItems.category',
        'mainImage',
        'slug',
        'taggedItems.tag',
    ];

    public function __construct(PostService $service)
    {
        parent::__construct();

        $this->service = $service;
    }

    public function index(IndexRequest $request): AnonymousResourceCollection
    {
        $posts = $this->service->index($request->validated());

        $this->indexLoad($posts);

        return PostResource::collection($posts);
    }

    public function get(Post $post): PostResource
    {
        $this->load($post);

        return new PostResource($post);
    }
}
