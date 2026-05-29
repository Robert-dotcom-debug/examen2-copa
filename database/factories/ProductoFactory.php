<?php

namespace Database\Factories;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductoFactory extends Factory
{
    protected $model = Producto::class;

    public function definition(): array
    {
        $stock = fake()->numberBetween(0, 100);

        return [
            'categoria_id' => Categoria::query()->inRandomOrder()->value('id') ?? Categoria::factory(),
            'nombre' => ucfirst(fake()->words(3, true)),
            'sku' => fake()->unique()->bothify('SKU-####-??'),
            'precio' => fake()->randomFloat(2, 1, 5000),
            'stock' => $stock,
            'disponible' => $stock > 0,
        ];
    }
}