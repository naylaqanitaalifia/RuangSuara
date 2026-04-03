<?php

namespace Database\Seeders;

use App\Models\Admin\Admin;
use App\Models\Admin\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::create([
            'name' => 'Admin',
            'username' => 'admin1',
            'email' => 'admin1@gmail.com',
            'password' => 'admin12345',
        ]);

        Admin::create([
            'user_id' => $user->id
        ]);
    }
}
