<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Produksi',
            'email' => 'produksi@gmail.com',
            'password' => bcrypt('123456'),
            'role' => 'produksi'
        ]);

        User::create([
            'name' => 'Pimpinan',
            'email' => 'pimpinan@gmail.com',
            'password' => bcrypt('123456'),
            'role' => 'pimpinan'
        ]);
    }
}
