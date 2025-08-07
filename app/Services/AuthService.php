<?php

namespace App\Services;

use App\Models\User;
use App\Validators\UserValidator;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function AuthUser(array $data): array
    {
        UserValidator::validateAuth($data);

        $user = User::where('email', $data['email'])->first();

        if ((!$user) || !(Hash::check($data['password'], $user->password))) {
            throw new \Exception("User does not exist");
        }

        return [
            'token' => $user->createToken('web')->plainTextToken,
            'user_id' => $user->id,
        ];
    }

    public function RegUser(array $data): string
    {
        UserValidator::validateRegistr($data);
        $data['password'] = Hash::make($data['password']);
        $user = User::create($data);
        $token = $user->createToken('web')->plainTextToken;
        return $token;
    }
}
?>