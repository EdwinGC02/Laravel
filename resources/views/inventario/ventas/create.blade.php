@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-success text-white rounded-top-4">
            <h4 class="mb-0"><i class="fas fa-cash-register me-2"></i>Nueva Venta</h4>
        </div>
        <div class="card-body p-4">

            {{-- Mensaje de error --}}
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            @endif

            {{-- Mensajes de validación --}}
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            @endif

            <form action="{{ route('ventas.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-box me-2 text-success"></i>Producto
                    </label>
                    <select name="producto_id" class="form-select rounded-3 shadow-sm" required>
                        <option value="" disabled {{ old('producto_id') ? '' : 'selected' }}>Seleccione un producto</option>
                        @foreach($productos as $producto)
                            <option value="{{ $producto->codigo }}"
                                {{ old('producto_id') == $producto->codigo ? 'selected' : '' }}>
                                {{ $producto->nombre }} — Stock: {{ $producto->cantidad }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-sort-numeric-up-alt me-2 text-primary"></i>Cantidad Vendida
                    </label>
                    <input type="number" 
                           name="cantidad_vendida" 
                           class="form-control rounded-3 shadow-sm" 
                           min="1" 
                           value="{{ old('cantidad_vendida') }}" 
                           required>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('ventas.index') }}" class="btn btn-outline-secondary px-4">
                        <i class="fas fa-times me-1"></i>Cancelar
                    </a>
                    <button type="submit" class="btn btn-success px-4">
                        <i class="fas fa-save me-1"></i>Registrar Venta
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
