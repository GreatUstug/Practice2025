<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreatePostRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'text' => 'required|string|max:225',
        ];
    }
    public function messages(): array
    {
        return [
            'title.required' => 'The title is required.',
            'title.string'   => 'The title must be a string.',
            'title.max:225'  => 'The title may not be greater than 255 characters.',
            'text.required'  => 'The text of publication is required.',
            'text.string'    => 'The text must be a string.',
            'text.max:225'   => 'The text may not be greater than 255 characters.',
        ];
    }
}
