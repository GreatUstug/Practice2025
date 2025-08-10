<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AuthRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => 'required|email',
            'password' => 'required|string|max:225',
        ];
    }
    public function messages(): array
    {
        return [
            'email.required'     => 'The email is required.',
            'email.string'       => 'The email must be a format *****@*****.**',
            'password.required'  => 'The password is required.',
            'password.string'    => 'The pasword must be a string.',
            'password.max:225'   => 'The password may not be greater than 255 characters.',
        ];
    }
}
