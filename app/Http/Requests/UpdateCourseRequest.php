<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCourseRequest extends FormRequest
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
        // Get the ID of the course being updated from the route model binding
        $courseId = $this->route('course')->id;

        return [
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            
            'code' => [
                'sometimes', 
                'required', 
                'string', 
                'max:20',
                Rule::unique('courses', 'code')->ignore($courseId),
            ],
        ];
    }
    
    /**
     * Get the custom messages for validation errors.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'A course title must be provided if you are updating it.',
            'title.max' => 'The course title cannot exceed 255 characters.',
            'code.required' => 'A course code must be provided if you are updating it.',
            'code.unique' => 'This course code is already assigned to a different course.',
            'code.max' => 'The course code cannot exceed 20 characters.',
        ];
    }
}