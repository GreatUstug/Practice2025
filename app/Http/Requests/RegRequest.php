<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|max:255',
        ];
    }
    public function messages(): array
    {
        return [
            'name.required'      => 'The name of user is required.',
            'name.string'        => 'The name of user must be a string.',
            'name.max:225'       => 'The name of user may not be greater than 255 characters.',
            'email.required'     => 'The email is required.',
            'email.string'       => 'The email must be a format *****@*****.**',
            'email.unique:users' => 'The email must be unique.',
            'password.required'  => 'The password is required.',
            'password.string'    => 'The pasword must be a string.',
            'password.max:225'   => 'The password may not be greater than 255 characters.',
        ];
    }
}
