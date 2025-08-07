<?php
namespace App\Validators;

use Illuminate\Support\Facades\Validator;

class PostValidator
{
    public static function ValidateCreate(array $data)
    {
        Validator::make($data, [
            'title' => 'required|string|max:255',
            'text' => 'required|string|max:225',
        ])->validate();
    }
}
?>