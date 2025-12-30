<?php

namespace App\Services;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class PostService
{
    /** 
     * Get filtered posts based on user role.
     */
    public function getPostsForUser(User $user): Collection
    {
        return Post::with('user:id,name')
            ->when($user->role === 'student', function ($query) use ($user) {
                return $query->where(function ($q) use ($user) {
                    $q->where('user_id', $user->id)
                      ->orWhere('status', 'published');
                });
            })
            ->when($user->role === 'editor', function ($query) {
                return $query->where('status', 'review');
            })
            ->when($user->role === 'moderator', function ($query) {
                return $query->whereIn('status', ['ready', 'published']);
            })
            ->latest()
            ->get();
    }

    /**
     * Create a new post.
     */
    public function createPost(User $user, array $data): Post
    {
        return $user->posts()->create([
            'title' => $data['title'],
            'body' => $data['body'],
            'status' => 'draft',
        ]);
    }

    /**
     * Update an existing post.
     */
    public function updatePost(Post $post, array $data): bool
    {
        return $post->update($data);
    }

    /**
     * Transition post status.
     */
    public function changeStatus(Post $post, string $status): bool
    {
        return $post->update(['status' => $status]);
    }

    /**
     * Get only published posts for the public feed.
     */
    public function getPublicFeed(): Collection
    {
        return Post::with('user:id,name')
            ->where('status', 'published')
            ->latest()
            ->get();
    }
}