@extends('layouts.app')

@section('title', 'Editar Producto')

@section('content')
<div class="card">
    <h2>✏️ Editar Producto</h2>
    
    <form action="{{ route('productos.update', $producto) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="nombre">Nombre del Producto *</label>
            <input type="text" 
                   name="nombre" 
                   id="nombre" 
                   class="form-control @error('nombre') is-invalid @enderror" 
                   value="{{ old('nombre', $producto->nombre) }}"
                   required>
            @error('nombre')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="precio">Precio (€) *</label>
            <input type="number" 
                   name="precio" 
                   id="precio" 
                   class="form-control @error('precio') is-invalid @enderror" 
                   value="{{ old('precio', $producto->precio) }}"
                   step="0.01"
                   min="0.01"
                   required>
            @error('precio')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="stock">Stock (unidades) *</label>
            <input type="number" 
                   name="stock" 
                   id="stock" 
                   class="form-control @error('stock') is-invalid @enderror" 
                   value="{{ old('stock', $producto->stock) }}"
                   min="0"
                   required>
            @error('stock')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex" style="gap: 10px;">
            <button type="submit" class="btn btn-primary">💾 Actualizar Producto</button>
            <a href="{{ route('productos.index') }}" class="btn btn-secondary">❌ Cancelar</a>
        </div>
    </form>
</div>
@endsection
