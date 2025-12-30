<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;


class UpdateStudentProfileRequest extends FormRequest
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
        $profileId = $this->route('student_profile') ? $this->route('student_profile')->id : null;
        return [
            'student_id' => [
                'required',
                'integer',
                'exists:students,id',
                // CRITICAL: The student_id must be unique, ignoring the current profile ID
                Rule::unique('student_profiles', 'student_id')->ignore($profileId),
            ],
            'age' => 'required|integer|min:5|max:100',
            'father_name' => 'required|string|max:255',
            'mother_name' => 'required|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'student_id.required' => 'The Student ID is required to link the profile.',
            'student_id.exists' => 'The selected Student does not exist.',
            'student_id.unique' => 'This Student already has an existing profile.',
            'age.required' => 'Age is required.',
            'age.min' => 'The student must be at least :min years old.',
            'age.max' => 'The age is ridiculously high.',
            'father_name.required' => 'The father\'s name is required.',
            'mother_name.required' => 'The mother\'s name is required.',
        ];
    }
}
