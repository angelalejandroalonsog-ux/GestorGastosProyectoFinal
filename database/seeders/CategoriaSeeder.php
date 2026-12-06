<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            'Alimentación',
            'Transporte',
            'Entretenimiento',
            'Educación',
            'Salud',
            'Servicios',
            'Vivienda',
            'Tecnología',
            'Ropa',
            'Otros',
        ];

        foreach ($categorias as $categoria) {
            Categoria::firstOrCreate([
                'nombre' => $categoria,
            ]);
        }
    }
}
