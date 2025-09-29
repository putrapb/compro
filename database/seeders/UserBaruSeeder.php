<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserBaruSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Putra Pertama',
            'username' => 'putrapb',
            'email' => 'putrapb281@gmail.com',
            'password' => Hash::make('12345678'),
        ]);
    }
}