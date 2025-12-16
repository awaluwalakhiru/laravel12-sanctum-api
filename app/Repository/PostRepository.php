<?php

namespace App\Repository;

use App\Http\Resources\PostResource;
use App\Interfaces\PostInterface;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class PostRepository implements PostInterface
{
    protected $model;
    public $customRequest;

    public function __construct(Post $model, Request $request)
    {
        $this->model = $model;
        $this->customRequest = $request;
    }

    public function index()
    {
        $paginatedPosts = $this->model->with('user')->latest()->paginate(10);
        $posts = PostResource::collection($paginatedPosts);

        $result = customResponse(
            [
                'status' => Response::HTTP_OK,
                'message' => 'Posts retrieved successfully',
                'body' => $posts
            ]
        );

        return $result;
    }

    public function store($data)
    {
        $inserted = [
            'title' => $data['title'],
            'body' => $data['body'],
            'user_id' => Auth::user()->id,
        ];

        $post = $this->model->create($inserted);

        $result = customResponse(
            [
                'status' => Response::HTTP_CREATED,
                'message' => 'Post created successfully',
                'body' => new PostResource($post)
            ]
        );

        return $result;
    }

    public function show($id)
    {
        $post = $this->model->find($id);

        $result = customResponse(
            [
                'status' => Response::HTTP_FOUND,
                'message' => 'Post retrieved successfully',
                'body' => new PostResource($post)
            ]
        );

        return $result;
    }

    public function update($id, $data)
    {
        $post = $this->model->find($id);
        if ($post) {
            $updated = [
                'title' => $data['title'],
                'body' => $data['body'],
            ];

            $post->update($updated);

            $result = customResponse(
                [
                    'status' => Response::HTTP_OK,
                    'message' => 'Post updated successfully',
                    'body' => new postResource($post)
                ]
            );
            return $result;
        }

        return customResponse(
            [
                'status' => Response::HTTP_NOT_FOUND,
                'message' => 'Post not found',
                'body' => null
            ]
        );
    }

    public function destroy($id)
    {
        $post = $this->model->findById($id);
        if ($post) {
            $post->delete();
            $result = customResponse(
                [
                    'status' => Response::HTTP_NO_CONTENT,
                    'message' => 'Post deleted successfully',
                    'body' => null
                ]
            );
            return $result;
        }

        return customResponse(
            [
                'status' => Response::HTTP_NOT_FOUND,
                'message' => 'Post deletion failed. Post not found',
                'body' => null
            ]
        );
    }
}
