 <?php

use App\Models\Product;

Product::create(['nombre' => 'Producto 1', 'descripcion' => 'Descripción del Producto 1', 'precio' => 10.50, 'stock' => 100]);
Product::create(['nombre' => 'Producto 2', 'descripcion' => 'Descripción del Producto 2', 'precio' => 20.00, 'stock' => 50]);
