<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('categoria_id')
                ->constrained('categorias')
                ->cascadeOnDelete();

            $table->string('nombre', 150);
            $table->string('sku', 50)->unique();
            $table->decimal('precio', 10, 2);
            $table->integer('stock');
            $table->boolean('disponible')->default(true);
            $table->timestamps();
        });

        DB::statement('ALTER TABLE productos ADD CONSTRAINT productos_precio_check CHECK (precio >= 0)');
        DB::statement('ALTER TABLE productos ADD CONSTRAINT productos_stock_check CHECK (stock >= 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};