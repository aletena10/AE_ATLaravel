<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    // Muestra la lista de todos los productos disponibles
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    // Muestra los detalles de un producto específico
    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('products.show', compact('product'));
    }
}