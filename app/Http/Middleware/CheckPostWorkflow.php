<?php

namespace App\Http\Middleware;

use App\Models\Post;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;


class CheckPostWorkflow
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $requiredRole): Response
    {
        $user = $request->user();
        // Get the post from the route (e.g., /posts/{post})
        $post = $request->route('post'); 

        // 1. Admins always pass
        if ($user && $user->role === 'admin') {
            return $next($request);
        }

        // 2. Check if the User has the required role for this route
        if ($user && $user->role !== $requiredRole) {
            abort(403, 'Your role does not have access to this action.');
        }

        // 3. Stage-specific logic (Contextual Checks)
        if ($post) {
            if ($user->role === 'editor' && $post->status !== 'review') {
                abort(403, 'Editors can only touch posts in the Review stage.');
            }

            if ($user->role === 'moderator' && !in_array($post->status, ['review', 'ready'])) {
                abort(403, 'Moderators can only touch posts in Review or Ready stages.');
            }
            
            if ($user->role === 'student' && $post->status !== 'draft') {
                abort(403, 'Students cannot edit posts once they are submitted.');
            }
        }
        return $next($request);
    }
}
