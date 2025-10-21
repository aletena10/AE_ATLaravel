<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id(); // Campo autoincremental para la clave primaria
            $table->string('nombre'); // Campo para el nombre del producto (texto corto)
            $table->text('descripcion'); // Campo para la descripción (texto largo)
            $table->decimal('precio', 8, 2); // Campo para el precio (8 dígitos totales, 2 decimales)
            $table->integer('stock'); // Campo para la cantidad en stock (número entero)
            $table->timestamps(); // Campos created_at y updated_at automáticamente
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};