<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateIdeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Get the ID of the IDE being updated from the route
        $ideId = $this->route('ide')->id;

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('ides', 'name')->ignore($ideId)
            ],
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
