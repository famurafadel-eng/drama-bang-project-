<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@dramabang.com'],
            [
                'name' => 'Admin DramaBang',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        $member = User::firstOrCreate(
            ['email' => 'user@dramabang.com'],
            [
                'name' => 'Rasyid Penonton',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );

        $member->wallet()->updateOrCreate(
            [],
            ['coin_balance' => 120]
        );
    }
}
