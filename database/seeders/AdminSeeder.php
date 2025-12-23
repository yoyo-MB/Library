<?php

namespace Database\Seeders;
use App\Models\Admin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

  class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::updateOrCreate(
            ['email' => 'yumna@gmail.com'],
            [
                'name' => 'Yumna',
                'password' => '123456', // will be hashed via Admin model's 'hashed' cast
            ]
        );
    }
}
