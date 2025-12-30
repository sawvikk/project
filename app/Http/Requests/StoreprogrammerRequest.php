<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreprogrammerRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'email' => 'required|string|max:255',
            'birthplace_id' => ['required', 'integer', 'exists:birthplaces,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Name is required',
            'name.string' => 'Name should be string',
            'name.max' => 'Programmer name should not be that size,Shame on you !',
            'email.required' => 'Email is required',
            'email.string' => 'Email should be string',
            'email.max' => 'Programmer email should not be that size,Shame on you !',
            'birthplace_id.unique' => 'A programmer with this name is already registered to this birthplace.',
        ];
    }
}
