<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Default Admin User
        User::create([
            'nama' => 'Administrator',
            'email' => 'admin@ppdb.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        $this->command->info('✓ Admin default berhasil dibuat');
        $this->command->info('  Email: admin@ppdb.com');
        $this->command->info('  Password: password');
        $this->command->warn('  ⚠️  Harap ganti password setelah login pertama kali!');
    }
}
