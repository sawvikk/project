<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentRequest extends FormRequest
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
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $studentId = $this->route('student')->id;
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => [
                'sometimes',
                'required',
                'email',
                Rule::unique('students', 'email')->ignore($studentId)
            ],
            'birthplace_id' => ['sometimes', 'required', 'integer', 'exists:birthplaces,id'],
            'age' => 'required|integer|min:5|max:100',
            'father_name' => 'required|string|max:255',
            'mother_name' => 'required|string|max:255',
            'course_ids' => ['nullable', 'array'],
            'course_ids.*' => ['integer', 'exists:courses,id'],
            'ide_ids' => ['nullable', 'array'],
            'ide_ids.*' => ['integer', 'exists:ides,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Name is required',
            'name.string' => 'Name should be string',
            'name.max' => 'Student name should not be that size, Shame on you !',
            'email.required' => 'Email is required',
            'email.email' => 'Email should be rightly structured',
            'email.unique' => 'This email is already registered to another Student.',
            'age.required' => 'Age is required for the profile update.',
            'father_name.required' => 'The father\'s name is required for the profile update.',
            'birthplace_id.exists' => 'That location is not a valid birthplace option.',
            'mother_name.required' => 'The mother\'s name is required for the profile update.',
            'ide_ids.*.exists' => 'One or more selected IDEs are invalid.',
        ];
    }
}
