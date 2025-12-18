<?php

namespace App\Models;

 use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'username',
        'name',
        'email',
        'password',
        'role',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }
    protected static function booted(): void
    {
        static::creating(function (User $user) {
//            dd('I AM RUNNING!'); // <--- Add this temporarily
            // 1. Find the user with the highest user_code (ignore users with NULL)
            // We use 'static::' instead of 'User::' to refer to the current class
            $lastUser = static::whereNotNull('user_code')
                ->orderBy('user_code', 'desc')
                ->first();

            $nextNumber = 1;

            // 2. If a user exists, extract the number
            if ($lastUser) {
                // Remove 'USR-' and turn '00001' into integer 1
                $lastNumber = (int) str_replace('USR-', '', $lastUser->user_code);
                $nextNumber = $lastNumber + 1;
            }

            // 3. Assign the new code
            $user->user_code = 'USR-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
        });
    }
}
