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
            'name' => 'Administrator1',
            'email' => 'admin@gmail.com',
            'password' => hash::make('admin123'),
        ]);

        // User::create([
        //     'name' => 'Administrator2',
        //     'email' => 'mimin@gmail.com',
        //     'password' => hash::make('admin123'),
        // ]);
    }
}
