<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class CleanDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Truncate all tables except users
        DB::table('pengumuman_hasil')->truncate();
        DB::table('berkas_peserta')->truncate();
        DB::table('konfirmasi_pemberkasan')->truncate();
        DB::table('relasi_id')->truncate();
        DB::table('wali_murid')->truncate();
        DB::table('orang_tua')->truncate();
        DB::table('data_periodik')->truncate();
        DB::table('peserta_didik')->truncate();
        DB::table('pendaftaran')->truncate();
        DB::table('notifications')->truncate();
        
        // Delete all users except admin
        DB::table('users')->where('role', 'user')->delete();
        
        // Ensure there's one admin
        $admin = User::where('role', 'admin')->first();
        if (!$admin) {
            User::create([
                'name' => 'Administrator',
                'email' => 'admin@ppdb.sch.id',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]);
            $this->command->info('Admin user created: admin@ppdb.sch.id / admin123');
        } else {
            $this->command->info('Admin user exists: ' . $admin->email);
        }

        // Enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->command->info('Database cleaned successfully!');
    }
}
