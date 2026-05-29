<?php

namespace Database\Factories;

use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;

class CategoriaFactory extends Factory
{
    protected $model = Categoria::class;

    public function definition(): array
    {
        return [
            'nombre' => fake()->unique()->randomElement([
                'Tecnología',
                'Hogar',
                'Papelería',
                'Ropa',
                'Alimentos',
                'Electrónica',
                'Limpieza',
                'Deportes',
            ]),
            'descripcion' => fake()->sentence(10),
            'activo' => true,
        ];
    }
}