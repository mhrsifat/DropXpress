<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
       
        $usersData = [
            ['name' => 'Admin User', 'email' => 'admin@gmail.com', 'role' => 'admin'],
            
            ['name' => 'Normal User', 'email' => 'user@gmail.com', 'role' => 'user'],
            
            ['name' => 'MhrSifat', 'email' => 'mhrsifat@gmail.com', 'role' =>'user'],
        ];

        foreach ($usersData as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'email_verified_at' => now(),
                    'password' => bcrypt('12345678'),
                    'remember_token' => Str::random(10),
                ]
            );

        }
    }
}