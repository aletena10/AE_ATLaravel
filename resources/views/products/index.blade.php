@extends('layouts.app')
@section('content')
    <h2>Lista de Productos</h2>
    @foreach ($products as $product)
        <p>{{ $product->nombre }} - <a href="{{ route('products.show', $product->id) }}">Ver detalle</a></p>
    @endforeach
@endsection