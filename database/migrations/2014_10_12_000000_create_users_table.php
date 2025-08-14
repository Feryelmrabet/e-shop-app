<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('firstName');
            $table->string('lastName')->nullable();
            $table->string('email')->unique();
            $table->string('password');
            $table->string('mobile')->nullable();
            $table->boolean('is_admin')->default(false);
            $table->string('role')->default('user');
            $table->timestamps();
        });

        // Create admin user
        \App\Models\User::create([
            'firstName' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('password'),
            'is_admin' => true,
            'role' => 'admin' 
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};