<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $categoriaIds = Categoria::pluck('id');

        Producto::factory()
            ->count(20)
            ->create([
                'categoria_id' => fn () => $categoriaIds->random(),
            ]);
    }
}