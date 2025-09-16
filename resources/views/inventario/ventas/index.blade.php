@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <!-- Encabezado -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold text-success">
            <i class="bi bi-cash-stack"></i> Gestión de Ventas
        </h1>
        <a href="{{ route('inventario.menu') }}" class="btn btn-outline-dark rounded-pill shadow-sm">
            ⬅️ Volver al Menú Principal
        </a>
    </div>

    <!-- Botón nueva venta -->
    <div class="mb-3">
        <a href="{{ route('ventas.create') }}" class="btn btn-success shadow-sm">
            <i class="bi bi-plus-circle-fill"></i> Nueva Venta
        </a>
    </div>

    <!-- Mensajes -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @elseif(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Tabla de ventas -->
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-header bg-success text-white fw-bold d-flex align-items-center">
            <i class="bi bi-list-ul me-2"></i> Lista de Ventas
        </div>
        <div class="card-body p-0">
            <table class="table table-hover table-bordered align-middle mb-0">
                <thead class="table-dark text-center">
                    <tr>
                        <th>ID</th>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio Unitario</th>
                        <th>Total</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ventas as $venta)
                        <tr class="text-center">
                            <td class="fw-semibold">{{ $venta->id }}</td>
                            <td>{{ $venta->producto->nombre }}</td>
                            <td>
                                <span class="badge bg-info text-dark fs-6 px-3 py-2">
                                    {{ $venta->cantidad_vendida }}
                                </span>
                            </td>
                            <td class="text-primary fw-bold">
                                ${{ number_format($venta->precio_unitario, 2) }}
                            </td>
                            <td class="text-success fw-bold">
                                ${{ number_format($venta->total, 2) }}
                            </td>
                            <td>
                                <i class="bi bi-calendar3"></i> {{ \Carbon\Carbon::parse($venta->fecha)->format('d/m/Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="bi bi-emoji-frown fs-3"></i><br>
                                No hay ventas registradas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
