<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStudentRequest extends FormRequest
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
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:students,email'],
            'birthplace_id' => ['required', 'integer', 'exists:birthplaces,id'],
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
            'name.required' => 'The student\'s full name is required.',
            'email.required' => 'The email address is required.',
            'email.unique' => 'This email is already registered to another student.',
            'birthplace_id.required' => 'You must select a birthplace for the student.',
            'birthplace_id.exists' => 'The selected birthplace does not exist in our records.',
            'course_ids.*.exists' => 'One or more selected courses are invalid.',
            'age.required' => 'Age is required for the profile.',
            'father_name.required' => 'The father\'s name is required for the profile.',
            'mother_name.required' => 'The mother\'s name is required for the profile.',
            'ide_ids.*.exists' => 'One or more selected IDEs are invalid.',
        ];
    }
}
