<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create or update an admin user
        $email = 'admin@hotel.local';
        $user = User::firstOrNew(['email' => $email]);
        $user->name = 'Administrator';
        $user->phone = $user->phone ?? '0000000000';
        $user->usertype = 'admin';
        // Always reset password on seed to ensure access
        $user->password = Hash::make('Admin@12345');
        $user->save();

        // Optionally, you can add more seeders here (rooms, etc.)
        // $this->call([
        //     OtherSeeder::class,
        // ]);
    }
}
