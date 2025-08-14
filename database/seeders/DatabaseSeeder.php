<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        User::create([
            'firstName' => 'Admin',
            'lastName' => 'User',
            'email' => 'admin@gmail.com',
            'mobile' => '12345678', // Add mobile number
            'password' => bcrypt('password'),
            'is_admin' => true
        ]);
    }
}
