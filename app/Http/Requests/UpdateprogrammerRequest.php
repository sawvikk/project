<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule; 

class UpdateprogrammerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $programmer = $this->route('programmer');
        $programmerId = $programmer ? $programmer->id : null;

        return [
            'name' => 'required|string|max:255',
            
            'email' => [
                'required',
                'string',
                'max:255',
                Rule::unique('programmers', 'email')->ignore($programmerId),
            ],
            
            'birthplace_id' => 'required|integer|exists:birthplaces,id',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Name is required',
            'name.string' => 'Name should be string',
            'name.max' => 'Programmer name should not be that size, Shame on you !',
            'email.required' => 'Email is required',
            'email.string' => 'Email should be string',
            'email.max' => 'Programmer email should not be that size, Shame on you !',
            'email.unique' => 'This email is already registered to another programmer.',
            'birthplace_id.required' => 'Birthplace is required.',
            'birthplace_id.integer' => 'Birthplace ID must be a number.',
            'birthplace_id.exists' => 'The selected birthplace is invalid.',
        ];
    }
}