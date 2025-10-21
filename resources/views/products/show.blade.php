@extends('layouts.app')
@section('content')
    <h2>Detalle del Producto</h2>
    <p>Nombre: {{ $product->nombre }}</p>
    <p>Descripción: {{ $product->descripcion }}</p>
    <p>Precio: {{ $product->precio }}€</p>
    <p>Stock: {{ $product->stock }}</p>
@endsection