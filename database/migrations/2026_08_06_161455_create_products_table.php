<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {

            $table->id();

            // Relaciones
            $table->foreignId('category_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('brand_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();

            // Identificación
            $table->string('sku', 50)->unique();
            $table->string('barcode', 100)->nullable()->unique();

            // Información
            $table->string('name', 150);
            $table->string('slug')->unique();

            $table->string('short_description')->nullable();
            $table->longText('description')->nullable();

            // Precios
            $table->decimal('cost', 12, 2)->default(0);
            $table->decimal('price', 12, 2);
            $table->decimal('offer_price', 12, 2)->nullable();

            // Inventario
            $table->integer('stock')->default(0);
            $table->integer('minimum_stock')->default(0);

            // Unidad
            $table->string('unit', 20)->default('Unidad');

            // Dimensiones
            $table->decimal('weight', 10, 3)->nullable();
            $table->decimal('length', 10, 2)->nullable();
            $table->decimal('width', 10, 2)->nullable();
            $table->decimal('height', 10, 2)->nullable();

            // Estado
            $table->boolean('featured')->default(false);
            $table->boolean('active')->default(true);

            $table->timestamps();

            $table->index(['category_id', 'brand_id']);
            $table->index(['active', 'featured']);
            $table->index('name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

