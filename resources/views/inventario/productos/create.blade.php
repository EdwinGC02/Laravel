@extends('layouts.app')

@section('content')
<div class="container mt-5 d-flex justify-content-center">
    <div class="card shadow-lg border-0 rounded-4 w-75">
        <div class="card-header bg-primary text-white fw-bold d-flex align-items-center">
            <i class="bi bi-box-seam-fill me-2"></i> Nuevo Producto
        </div>
        <div class="card-body p-4">

            <!-- Errores globales -->
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show shadow-sm">
                    <i class="bi bi-exclamation-triangle-fill"></i> Corrige los siguientes errores:
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form action="{{ route('productos.store') }}" method="POST">
                @csrf

                <!-- Código -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-upc-scan me-1"></i> Código
                    </label>
                    <input type="text" 
                           name="codigo" 
                           class="form-control shadow-sm @error('codigo') is-invalid @enderror" 
                           placeholder="Ej: PRD-001" 
                           value="{{ old('codigo') }}" 
                           required>
                    @error('codigo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Nombre -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-tag-fill me-1"></i> Nombre
                    </label>
                    <input type="text" 
                           name="nombre" 
                           class="form-control shadow-sm @error('nombre') is-invalid @enderror" 
                           placeholder="Nombre del producto" 
                           value="{{ old('nombre') }}" 
                           required>
                    @error('nombre')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Descripción -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-card-text me-1"></i> Descripción
                    </label>
                    <textarea name="descripcion" 
                              class="form-control shadow-sm @error('descripcion') is-invalid @enderror" 
                              rows="3" 
                              placeholder="Descripción breve...">{{ old('descripcion') }}</textarea>
                    @error('descripcion')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Cantidad -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-123 me-1"></i> Cantidad
                    </label>
                    <input type="number" 
                           name="cantidad" 
                           class="form-control shadow-sm @error('cantidad') is-invalid @enderror" 
                           min="1" 
                           value="{{ old('cantidad') }}" 
                           required>
                    @error('cantidad')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Precio -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-currency-dollar me-1"></i> Precio
                    </label>
                    <input type="number" 
                           step="0.01" 
                           name="precio" 
                           class="form-control shadow-sm @error('precio') is-invalid @enderror" 
                           placeholder="0.00" 
                           value="{{ old('precio') }}" 
                           required>
                    @error('precio')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Botones -->
                <div class="d-flex justify-content-end mt-4">
                    <a href="{{ route('productos.index') }}" class="btn btn-outline-secondary me-2 rounded-pill">
                        <i class="bi bi-x-circle"></i> Cancelar
                    </a>
                    <button type="submit" class="btn btn-success rounded-pill shadow-sm">
                        <i class="bi bi-check-circle-fill"></i> Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
