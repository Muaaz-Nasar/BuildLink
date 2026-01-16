<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name'=>'Admin User',
            'email'=>'admin@example.com',
            'password'=>Hash::make('password'),
            'role'=>'admin'
        ]);

        User::create([
            'name'=>'Client User',
            'email'=>'client@example.com',
            'password'=>Hash::make('password'),
            'role'=>'client'
        ]);

        User::create([
            'name'=>'Provider User',
            'email'=>'provider@example.com',
            'password'=>Hash::make('password'),
            'role'=>'worker',
            'skill_category'=>'general',
            'service_area'=>'city',
        ]);
    }
}