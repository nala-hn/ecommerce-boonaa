<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin Boonaa',
            'email' => 'admin@mail.com',
            'password' => Hash::make('12344321'),
            'is_admin' => true,
            'email_verified_at' => now(),
        ]);
    }
}
