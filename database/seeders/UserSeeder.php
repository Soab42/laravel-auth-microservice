<?php

namespace Database\Seeders;

use App\Models\User;
//use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Soab Mahmud',
            'username' => 'soab_mahmud',
            'email' => 'syfuddhin@gmail.com',
            'password' => 'password', // The factory will hash this automatically
            'phone' => '0123456789',
            'role' => 'admin',
        ]);

        // Optional: Create 10 random users
        User::factory(10)->create();
    }


}
