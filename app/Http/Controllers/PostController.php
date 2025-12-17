<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRequest;
use App\Models\Post;
use App\Repository\PostRepository;
use Illuminate\Http\Request;

class PostController extends Controller
{
    protected PostRepository $postRepository;

    public function __construct(PostRepository $postRepository)
    {
        $this->postRepository = $postRepository;
    }

    public function index()
    {
        return $this->postRepository->index();
    }

    public function store(PostRequest $request)
    {
        return $this->postRepository->store($request->validated());
    }

    public function show(Post $post)
    {
        return $this->postRepository->show($post);
    }

    public function update(PostRequest $request, Post $post)
    {
        return $this->postRepository->update($post->id, $request->validated());
    }

    public function destroy(Post $post)
    {
        return $this->postRepository->destroy($post->id);
    }
}
