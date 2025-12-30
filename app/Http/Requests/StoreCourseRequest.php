<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCourseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; 
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:20', 'unique:courses,code'],
        ];
    }

    /**
     * Get the custom messages for validation errors.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'The course title is mandatory.',
            'title.max' => 'The course title cannot exceed 255 characters.',
            'code.required' => 'A unique course code is required.',
            'code.unique' => 'This course code is already in use.',
            'code.max' => 'The course code cannot exceed 20 characters.',
        ];
    }
}