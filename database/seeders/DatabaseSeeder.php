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
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin TVRI Maluku',
                'role' => 'super_admin',
                'jabatan' => 'Super Admin',
                'email' => 'admin@tvrimaluku.go.id',
                'password' => Hash::make('tvri2026'),
                'email_verified_at' => now(),
            ]
        );

        $this->call([
            ArchiveSeeder::class,
            ProgramEccSeeder::class,
            NewsArchiveSeeder::class,
            KmbArchiveSeeder::class,
            PromoArchiveSeeder::class,
        ]);
    }
}
