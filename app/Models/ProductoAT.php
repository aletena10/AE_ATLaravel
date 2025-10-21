<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductoAT extends Model
{
    protected $table = 'products'; // Especifica el nombre de la tabla
    protected $fillable = ['nombre', 'descripcion', 'precio', 'stock']; // Campos que se pueden asignar masivamente
}