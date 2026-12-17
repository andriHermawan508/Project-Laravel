<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents; // Keep the import
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    use WithoutModelEvents; // Add this line inside the class

    public function run(): void
    {
        // Your seeding logic here
        User::create([
            'name'=>'Admin ',
            'email'=>'adminn@tokoandri.com',
            'password'=>Hash::make('admin123'),
        ]);
    }
}