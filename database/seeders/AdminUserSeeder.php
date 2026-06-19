<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Check if admin user already exists
        $adminExists = User::where('email', 'admin@sofsrea.org')->exists();
        
        if (!$adminExists) {
            User::create([
                'name' => 'SOFSREA Admin',
                'email' => 'admin@sofsrea.org',
                'password' => Hash::make('password'), // Change this in production!
                'is_admin' => true,
            ]);
            $this->command->info('Admin user created successfully!');
        } else {
            // Update existing user to be admin
            User::where('email', 'admin@sofsrea.org')->update(['is_admin' => true]);
            $this->command->info('Existing user updated to admin!');
        }
    }
}