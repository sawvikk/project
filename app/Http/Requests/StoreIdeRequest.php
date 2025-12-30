<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreIdeRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Change to true to allow the request
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:ides,name'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The IDE name is mandatory.',
            'name.unique' => 'This IDE is already in our list.',
        ];
    }
}