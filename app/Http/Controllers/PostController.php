<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use App\Services\PostService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Inertia\Inertia;

class PostController extends Controller implements HasMiddleware
{
    protected $postService;

    public function __construct(PostService $postService)
    {
        $this->postService = $postService;
    }

    public static function middleware(): array
    {
        return [
            new Middleware('workflow:student', only: ['create', 'store']),
            new Middleware('workflow:editor', only: ['updateStatusToReady']),
            new Middleware('workflow:moderator', only: ['publish', 'destroy']),
        ];
    }

    
    public function index()
    {
        return Inertia::render('Posts/Index', [
            'posts' => $this->postService->getPostsForUser(Auth::user()),
        ]);
    }


    public function create()
    {
        return Inertia::render('Posts/Create');
    }

    /**
     * Store a new post as 'draft'.
     */
    public function store(StorePostRequest $request)
    {
        $this->postService->createPost($request->user(), $request->validated());

        return redirect()->route('posts.index')
            ->with('success', 'Post saved as draft.');
    }

    /**
     * Student "Submits" the post to the Editor.
     */
    public function submit(Post $post)
    {
        // Ensure only the owner can submit
        if ($post->user_id !== Auth::id()) abort(403);

        $this->postService->changeStatus($post, 'review');

        return redirect()->route('posts.index')->with('success', 'Post submitted for review.');
    }

    public function edit(Post $post)
    {
        $user = Auth::user();

        // Permission check
        $canEdit = ($user->role === 'student' && $post->status === 'draft' && $post->user_id === $user->id) ||
            ($user->role === 'editor' && $post->status === 'review') ||
            ($user->role === 'admin');

        if (!$canEdit) {
            abort(403, 'You are not allowed to edit this post in its current status.');
        }

        return Inertia::render('Posts/Edit', [
            'post' => $post
        ]);
    }

    public function update(UpdatePostRequest $request, Post $post)
    {
        $this->postService->updatePost($post, $request->validated());

        return redirect()->route('posts.index')
            ->with('success', 'Post updated successfully by ' . Auth::user()->role);
    }

    /**
     * Logic for Editors to move post to 'ready'.
     */
    public function updateStatusToReady(Post $post)
    {
        $this->postService->changeStatus($post, 'ready');
        return redirect()->route('posts.index')->with('success', 'Post marked as ready.');
    }

    /**
     * Logic for Moderators to 'publish' a post.
     */
    public function publish(Post $post)
    {
        $this->postService->changeStatus($post, 'published');
        return redirect()->route('posts.index')->with('success', 'Post is now live!');
    }

    public function show(Post $post)
    {
        $user = Auth::user();
        if ($user->role === 'student' && $post->status !== 'published' && $post->user_id !== $user->id) {
            abort(403, 'You cannot view this post until it is published.');
        }

        return Inertia::render('Posts/Show', [
            'post' => $post->load('user:id,name'),
        ]);
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('posts.index')->with('success', 'Post deleted.');
    }

    public function publicFeed()
    {
        return Inertia::render('Posts/Feed', [
            'posts' => $this->postService->getPublicFeed()
        ]);
    }
}
