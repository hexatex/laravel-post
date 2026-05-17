<?php

namespace Hexatex\LaravelPost\Http\Controllers\Admin;

use Hexatex\LaravelMisc\Controller;
use Hexatex\LaravelPost\Post\Contracts\Post;
use Hexatex\LaravelPost\Post\Contracts\PostService;
use Hexatex\LaravelPost\Post\Requests\Admin\IndexRequest;
use Illuminate\Contracts\View\View;

class PostController extends Controller
{
    protected $indexLoad = ['mainImage'];
    protected $load = ['mainImage'];

    public function __construct(PostService $postService)
    {
        $this->postService = $postService;
    }

    public function index(IndexRequest $request): View
    {
        $posts = $this->postService->index($request->validated());

        $this->indexLoad($posts);

        return view('admin.post.index', compact('posts')); // Todo: need a view (vue)
    }

    public function show(Post $post): View
    {
        $this->load($post);

        return view('admin.post.show', compact('post')); // Todo: need a view (vue)
    }
}
