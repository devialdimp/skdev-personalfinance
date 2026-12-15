<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name'     => 'DEVIALDI MP',
            'username'     => 'devmp',
            'no_hp'    => '081234567890',
            'email'    => 'devmp@mail.com',
            'password' => Hash::make('12345678'),
        ]);
    }
}
