<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Repositories\PostRepository;
use Illuminate\Http\Request;

class PostController extends Controller
{
    protected $postRepository;

    public function __construct(PostRepository $postRepository)
    {
        $this->postRepository = $postRepository;
    }

    public function index(Request $request)
    {
        $posts = $this->postRepository->getByUserWithCursorPagination($request->user()->id);
        return response()->json($posts);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $post = $this->postRepository->create($validated);

        return response()->json([
            'message' => 'Post created successfully',
            'post' => $post,
        ], 201);
    }

    public function show(string $id)
    {
        $post = $this->postRepository->find($id);
        if (!$post) {
            return response()->json(['message' => 'Post not found'], 404);
        }
        return response()->json($post);
    }

    public function update(Request $request, string $id)
    {
        // if user is not the owner of the post, throw 403
        abort_if(!$request->user()->can('update', \App\Models\Post::class), 403);

        $post = $this->postRepository->find($id);
        if (!$post) {
            return response()->json(['message' => 'Post not found'], 404);
        }

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
        ]);

        $updatedPost = $this->postRepository->update($id, $validated);

        return response()->json([
            'message' => 'Post updated successfully',
            'post' => $updatedPost,
        ]);
    }

    public function destroy(string $id)
    {
        // if user is not the owner of the post, throw 403
        abort_if(!$this->postRepository->find($id)->user_id === auth()->user()->id, 403);

        $post = $this->postRepository->find($id);
        if (!$post) {
            return response()->json(['message' => 'Post not found'], 404);
        }
        
        $this->postRepository->delete($id);
        return response()->json(['message' => 'Post deleted successfully']);
    }
}
