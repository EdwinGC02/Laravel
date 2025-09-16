@extends('layouts.app')

@section('title', 'Gestión de Productos')

@section('content')
<div class="container mt-5">
    <!-- Encabezado principal -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold text-primary">
            <i class="bi bi-box-seam-fill"></i> Gestión de Productos
        </h1>
        <a href="{{ route('inventario.menu') }}" class="btn btn-outline-dark rounded-pill shadow-sm">
            ⬅️ Volver al Menú Principal
        </a>
    </div>

    <!-- Botón para crear producto -->
    <div class="mb-3">
        <a href="{{ route('productos.create') }}" class="btn btn-success shadow-sm">
            <i class="bi bi-plus-circle-fill"></i> Nuevo Producto
        </a>
    </div>

    <!-- Mensajes de éxito o error -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Lista de productos -->
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-header bg-primary text-white fw-bold d-flex align-items-center">
            <i class="bi bi-list-ul me-2"></i> Lista de Productos
        </div>
        <div class="card-body p-0">
            <table class="table table-hover table-bordered align-middle mb-0">
                <thead class="table-dark">
                    <tr class="text-center">
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Cantidad</th>
                        <th>Precio</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($productos as $producto)
                        <tr class="text-center">
                            <td class="fw-semibold">{{ $producto->codigo }}</td>
                            <td>{{ $producto->nombre }}</td>
                            <td>
                                <span class="badge bg-info text-dark px-3 py-2 fs-6">
                                    {{ $producto->cantidad }}
                                </span>
                            </td>
                            <td class="text-success fw-bold">
                                ${{ number_format($producto->precio, 2) }}
                            </td>
                            <td>
                                <a href="{{ route('productos.edit', $producto->codigo) }}" 
                                   class="btn btn-sm btn-warning shadow-sm me-1">
                                    <i class="bi bi-pencil-square"></i> Editar
                                </a>
                                <form action="{{ route('productos.destroy', $producto->codigo) }}" 
                                      method="POST" class="d-inline">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn btn-sm btn-danger shadow-sm" 
                                            onclick="return confirm('⚠️ ¿Seguro que deseas eliminar este producto?')">
                                        <i class="bi bi-trash-fill"></i> Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="bi bi-emoji-frown fs-3"></i><br>
                                No hay productos registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
