<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;

class PostController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of active posts.
     * Paginated (20 per page), excludes drafts and scheduled posts.
     */
    public function index(): JsonResponse
    {
        $posts = Post::active()
            ->with('user')
            ->latest('published_at')
            ->paginate(20);

        return response()->json($posts);
    }

    /**
     * Show the form for creating a new post.
     * Only authenticated users can access.
     */
    public function create(): string
    {
        return 'posts.create';
    }

    /**
     * Store a newly created post.
     * Only authenticated users can create posts.
     */
    public function store(StorePostRequest $request): JsonResponse
    {
        $post = $request->user()->posts()->create($request->validated());

        return response()->json($post, 201);
    }

    /**
     * Display the specified post.
     * Returns 404 if the post is a draft or scheduled.
     */
    public function show(Post $post): JsonResponse
    {
        if (! $post->isActive()) {
            abort(404);
        }

        $post->load('user');

        return response()->json($post);
    }

    /**
     * Show the form for editing the specified post.
     * Only the post author can access.
     */
    public function edit(Post $post): string
    {
        $this->authorize('modify', $post);

        return 'posts.edit';
    }

    /**
     * Update the specified post.
     * Only the post author can update.
     */
    public function update(UpdatePostRequest $request, Post $post): JsonResponse
    {
        $this->authorize('modify', $post);

        $post->update($request->validated());

        return response()->json($post);
    }

    /**
     * Remove the specified post.
     * Only the post author can delete.
     */
    public function destroy(Post $post): JsonResponse
    {
        $this->authorize('modify', $post);

        $post->delete();

        return response()->json(null, 204);
    }
}
