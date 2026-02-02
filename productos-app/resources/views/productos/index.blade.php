@extends('layouts.app')

@section('title', 'Lista de Productos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>📦 Lista de Productos</h2>
    <a href="{{ route('productos.create') }}" class="btn btn-primary">➕ Nuevo Producto</a>
</div>

@if($productos->count() > 0)
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Precio (€)</th>
            <th>Stock</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($productos as $producto)
        <tr>
            <td>{{ $producto->id }}</td>
            <td>{{ $producto->nombre }}</td>
            <td>{{ number_format($producto->precio, 2) }} €</td>
            <td>{{ $producto->stock }} unidades</td>
            <td>
                <a href="{{ route('productos.show', $producto) }}" class="btn btn-secondary btn-sm">👁 Ver</a>
                <a href="{{ route('productos.edit', $producto) }}" class="btn btn-warning btn-sm">✏️ Editar</a>
                <form action="{{ route('productos.destroy', $producto) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('¿Está seguro de eliminar este producto?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">🗑 Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="mt-3">
    {{ $productos->links() }}
</div>
@else
<div class="card">
    <p style="text-align: center; color: #666; font-size: 18px;">
        📭 No hay productos registrados. <a href="{{ route('productos.create') }}">Crear el primero</a>
    </p>
</div>
@endif
@endsection
