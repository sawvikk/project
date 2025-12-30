<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = $this->user();
        $post = $this->route('post'); // Automatically gets the Post model from the URL

        if ($user->role === 'student') {
            return $post->user_id === $user->id && $post->status === 'draft';
        }

        if ($user->role === 'editor') {
            return $post->status === 'review';
        }

        if ($user->role === 'admin') {
            return true;
        }

        return false;

    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:5', 'max:255'],
            'body'  => ['required', 'string', 'min:10'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.min' => 'Your title is a bit too short! Make it at least 5 characters.',
            'body.min'  => 'Please write a bit more content for your post.',
        ];
    }
}
