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
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('123456'),
            'level' => 1,  // admin
        ]);

        User::create([
            'name' => 'Nhi',
            'email' => 'nhi@gmail.com',
            'password' => Hash::make('123456'),
            'level' => 0,  // user thường
        ]);
    }
}
