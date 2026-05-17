<?php

namespace Hexatex\LaravelPost\Http\Controllers\Admin\Api;

use Hexatex\LaravelMisc\Controller;
use Hexatex\LaravelPost\Post\Contracts\Post;
use Hexatex\LaravelPost\Post\Contracts\PostService;
use Hexatex\LaravelPost\Post\Requests\Admin\IndexRequest;
use Hexatex\LaravelPost\Post\Requests\Admin\PostRequest;
use Hexatex\LaravelPost\Post\Resources\Admin\PostResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\JsonResponse;
use \Auth;

class PostController extends Controller
{
    protected $indexLoad = ['mainImage', 'author', 'slug'];
    protected $load = [
        'mainImage',
        'author',
        'categoryItems.category',
        'slug',
        'metadata',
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

    public function store(PostRequest $request): PostResource
    {
        $this->db->transaction(function () use ($request, &$post) {
            $post = $this->service->store($request->validated(), Auth::user());
        });

        $this->load($post);

        $post->load(['categoryItems.category', 'taggedItems.tag']);

        return new PostResource($post);
    }

    public function update(PostRequest $request, Post $post): PostResource
    {
        $this->db->transaction(function () use ($request, $post) {
            $this->service->update($request->validated(), $post);
        });

        $this->load($post);

        $post->load(['categoryItems.category', 'taggedItems.tag']);

        return new PostResource($post);
    }

    public function destroy(Post $post): JsonResponse
    {
        $this->db->transaction(function () use ($post) {
            $this->service->destroy($post);
        });

        return response()->json();
    }
}
