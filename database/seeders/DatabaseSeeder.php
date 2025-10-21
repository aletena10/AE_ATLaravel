<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Añadir productos de prueba
        Product::create([
            'nombre' => 'Producto 1',
            'descripcion' => 'Descripción del Producto 1',
            'precio' => 10.50,
            'stock' => 100
        ]);

        Product::create([
            'nombre' => 'Producto 2',
            'descripcion' => 'Descripción del Producto 2',
            'precio' => 20.00,
            'stock' => 50
        ]);
    }
}