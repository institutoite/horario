<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $numero = '71039910'; // Número visible para el usuario
        User::create([
            'name' => $numero,
            'email' => $numero . '@ite.com.bo',
            'password' => Hash::make('123456'),
            'role' => 'parent', // Rol correcto para acceso a hijos
        ]);
    }
}
