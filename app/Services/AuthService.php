<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function AuthUser(array $data): array
{
    $user = User::where('email', $data['email'])->first();
    
    if (!$user) {
        throw new \Exception("User does not exist");
    }

    if (!Hash::check($data['password'], $user->password)) {
          throw new \Exception("Password is incorrect");
    }

    return [
        'token' => $user->createToken('web')->plainTextToken,
        'user_id' => $user->id,
    ];
}

    public function RegUser(array $data): string
    {
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
        ]);
        $token = $user->createToken('web')->plainTextToken;
        return $token;
    }
}
