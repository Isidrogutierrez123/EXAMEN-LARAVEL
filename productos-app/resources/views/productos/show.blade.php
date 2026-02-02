@extends('layouts.app')

@section('title', 'Detalle del Producto')

@section('content')
<div class="card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>📋 Detalle del Producto</h2>
        <div class="d-flex" style="gap: 10px;">
            <a href="{{ route('productos.edit', $producto) }}" class="btn btn-warning">✏️ Editar</a>
            <a href="{{ route('productos.index') }}" class="btn btn-secondary">⬅️ Volver</a>
        </div>
    </div>

    <div>
        <div class="info-row">
            <div class="info-label">ID:</div>
            <div class="info-value">{{ $producto->id }}</div>
        </div>
        
        <div class="info-row">
            <div class="info-label">Nombre:</div>
            <div class="info-value">{{ $producto->nombre }}</div>
        </div>
        
        <div class="info-row">
            <div class="info-label">Precio:</div>
            <div class="info-value">{{ number_format($producto->precio, 2) }} €</div>
        </div>
        
        <div class="info-row">
            <div class="info-label">Stock:</div>
            <div class="info-value">{{ $producto->stock }} unidades</div>
        </div>
        
        <div class="info-row">
            <div class="info-label">Creado:</div>
            <div class="info-value">{{ $producto->created_at->format('d/m/Y H:i:s') }}</div>
        </div>
        
        <div class="info-row" style="border-bottom: none;">
            <div class="info-label">Actualizado:</div>
            <div class="info-value">{{ $producto->updated_at->format('d/m/Y H:i:s') }}</div>
        </div>
    </div>

    <div class="mt-3">
        <form action="{{ route('productos.destroy', $producto) }}" method="POST" onsubmit="return confirm('¿Está seguro de eliminar este producto?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">🗑 Eliminar Producto</button>
        </form>
    </div>
</div>
@endsection
