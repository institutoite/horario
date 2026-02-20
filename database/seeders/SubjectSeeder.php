<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        // Materias base para todos los usuarios
        $subjects = [
            ['name' => 'Matemáticas',      'color' => '#2E7D32', 'font_color' => '#fff'], // Verde oscuro
            ['name' => 'Lenguaje',         'color' => '#1565C0', 'font_color' => '#fff'], // Azul fuerte
            ['name' => 'C. Naturales',     'color' => '#EF6C00', 'font_color' => '#fff'], // Naranja vibrante
            ['name' => 'C. Sociales',      'color' => '#795548', 'font_color' => '#fff'], // Marrón (tierra/historia)
            ['name' => 'Historia',         'color' => '#6A1B9A', 'font_color' => '#fff'], // Púrpura profundo
            ['name' => 'Educación Física', 'color' => '#C62828', 'font_color' => '#fff'], // Rojo intenso
            ['name' => 'Artes Plásticas',  'color' => '#AD1457', 'font_color' => '#fff'], // Rosa fucsia
            ['name' => 'Música',           'color' => '#00ACC1', 'font_color' => '#fff'], // Turquesa/Cian
            ['name' => 'Tecnología',       'color' => '#455A64', 'font_color' => '#fff'], // Gris azulado (metálico)
            ['name' => 'Inglés',           'color' => '#283593', 'font_color' => '#fff'], // Indigo (clásico de idiomas)
            ['name' => 'Psicología',       'color' => '#FFD600', 'font_color' => '#222'], // Amarillo brillante
            ['name' => 'Filosofía',        'color' => '#00695C', 'font_color' => '#fff'], // Verde azulado (Teal)
            ['name' => 'Religión',         'color' => '#9E9D24', 'font_color' => '#222'], // Verde oliva/dorado
        ];
        $userId = 1; // Cambia por el usuario que desees
        foreach ($subjects as $subject) {
            DB::table('subjects')->insert([
                'user_id' => $userId,
                'name' => $subject['name'],
                'color' => $subject['color'],
                'font_color' => $subject['font_color'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
