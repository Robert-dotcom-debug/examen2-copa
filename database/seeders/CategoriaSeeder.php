<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            [
                'nombre' => 'Tecnología',
                'descripcion' => 'Productos tecnológicos y accesorios informáticos.',
                'activo' => true,
            ],
            [
                'nombre' => 'Hogar',
                'descripcion' => 'Productos útiles para el hogar.',
                'activo' => true,
            ],
            [
                'nombre' => 'Papelería',
                'descripcion' => 'Material escolar y de oficina.',
                'activo' => true,
            ],
            [
                'nombre' => 'Ropa',
                'descripcion' => 'Prendas de vestir y accesorios.',
                'activo' => true,
            ],
            [
                'nombre' => 'Alimentos',
                'descripcion' => 'Productos alimenticios de consumo general.',
                'activo' => true,
            ],
        ];

        foreach ($categorias as $categoria) {
            Categoria::firstOrCreate(
                ['nombre' => $categoria['nombre']],
                $categoria
            );
        }
    }
}
