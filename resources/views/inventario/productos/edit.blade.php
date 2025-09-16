@extends('layouts.app')

@section('content')
<div class="container mt-5 d-flex justify-content-center">
    <div class="card shadow-lg border-0 rounded-4 w-75">
        <div class="card-header bg-warning text-dark fw-bold d-flex align-items-center">
            <i class="bi bi-pencil-square me-2"></i> Editar Producto
        </div>
        <div class="card-body p-4">
            <form action="{{ route('productos.update', $producto->codigo) }}" method="POST">
                @csrf 
                @method('PUT')

                <!-- Código (solo lectura) -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-upc-scan me-1"></i> Código
                    </label>
                    <input type="text" name="codigo" class="form-control shadow-sm" value="{{ $producto->codigo }}" readonly>
                </div>

                <!-- Nombre -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-tag-fill me-1"></i> Nombre
                    </label>
                    <input type="text" name="nombre" class="form-control shadow-sm" value="{{ $producto->nombre }}" required>
                </div>

                <!-- Descripción -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-card-text me-1"></i> Descripción
                    </label>
                    <textarea name="descripcion" class="form-control shadow-sm" rows="3">{{ $producto->descripcion }}</textarea>
                </div>

                <!-- Cantidad -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-123 me-1"></i> Cantidad
                    </label>
                    <input type="number" name="cantidad" class="form-control shadow-sm" value="{{ $producto->cantidad }}" min="1" required>
                </div>

                <!-- Precio -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-currency-dollar me-1"></i> Precio
                    </label>
                    <input type="number" step="0.01" name="precio" class="form-control shadow-sm" value="{{ $producto->precio }}" required>
                </div>

                <!-- Botones -->
                <div class="d-flex justify-content-end mt-4">
                    <a href="{{ route('productos.index') }}" class="btn btn-outline-secondary me-2 rounded-pill">
                        <i class="bi bi-x-circle"></i> Cancelar
                    </a>
                    <button type="submit" class="btn btn-warning rounded-pill shadow-sm">
                        <i class="bi bi-check-circle-fill"></i> Actualizar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
