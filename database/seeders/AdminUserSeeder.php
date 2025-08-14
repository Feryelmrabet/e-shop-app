<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run() {
        User::updateOrCreate(
            ['email' => env('EMAIL', 'admin@gmail.com')], // Check if a user with this email exists
            [
                'name' => 'admin',
                'password' => bcrypt(env('PASSWORD', 'password')),
                'is_admin' => true,
            ]
        );
    }
}


