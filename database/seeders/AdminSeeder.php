<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::updateOrCreate(
            ['email' => 'admin@bprdan.co.id'],
            [
                'name'     => 'Administrator',
                'email'    => 'admin@bprdan.co.id',
                'password' => Hash::make('Admin@123'),
            ]
        );
    }
}
