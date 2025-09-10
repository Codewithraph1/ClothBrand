<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Admin::create([
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('123456'), // Change 'password' to a strong password
            'profile_image' => null,
            'instagram' => '[https://instagram.com/admin](https://instagram.com/admin)',
            'facebook' => '[https://facebook.com/admin](https://facebook.com/admin)',
            'whatsapp' => '1234567890',
        ]);
    }
}


// php artisan migrate:fresh --seed ////