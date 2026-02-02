@extends('layouts.app')

@section('title', 'Crear Producto')

@section('content')
<div class="card">
    <h2>➕ Crear Nuevo Producto</h2>
    
    <form action="{{ route('productos.store') }}" method="POST">
        @csrf
        
        <div class="form-group">
            <label for="nombre">Nombre del Producto *</label>
            <input type="text" 
                   name="nombre" 
                   id="nombre" 
                   class="form-control @error('nombre') is-invalid @enderror" 
                   value="{{ old('nombre') }}"
                   placeholder="Ej: Laptop HP"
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
                   value="{{ old('precio') }}"
                   step="0.01"
                   min="0.01"
                   placeholder="Ej: 599.99"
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
                   value="{{ old('stock') }}"
                   min="0"
                   placeholder="Ej: 50"
                   required>
            @error('stock')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex" style="gap: 10px;">
            <button type="submit" class="btn btn-primary">💾 Guardar Producto</button>
            <a href="{{ route('productos.index') }}" class="btn btn-secondary">❌ Cancelar</a>
        </div>
    </form>
</div>
@endsection
