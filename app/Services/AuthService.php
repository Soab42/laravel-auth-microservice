<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;

class AuthService
{
    /**
     * Handle the registration logic here
     */
    public function registerUser(array $data): User
    {
        // 1. Create User
        $user = User::create([
            'name'     => $data['name'],
            'username' => $data['username'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        // 2. Fire Event
        event(new Registered($user));

        return $user;
    }

    /**
     * Handle Login Logic
     */
    public function loginUser(string $identifier, string $password): array
    {
        // Find user logic...
        $user = User::where('email', $identifier)
            ->orWhere('username', $identifier)
            ->orWhere('phone', $identifier)
            ->first();

        // Check password...
        if (! $user || ! Hash::check($password, $user->password)) {
            throw new \Exception('Invalid credentials', 401);
        }

        // Return tokens...
        return [
            'user' => $user,
            'access_token' => $user->createToken('access_token', ['access-api'], now()->addMinutes(20))->plainTextToken,
            'refresh_token' => $user->createToken('refresh_token', ['issue-access-token'], now()->addDays(7))->plainTextToken,
        ];
    }
}
