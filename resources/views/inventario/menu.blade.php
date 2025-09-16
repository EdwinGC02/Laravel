@extends('layouts.app')

@section('content')
<div class="container text-center mt-5">
    <h1 class="mb-4">Gestión de Inventario</h1>
    <p class="lead mb-5">Selecciona una opción para continuar</p>

    <div class="row justify-content-center">
        <div class="col-md-4">
            <a href="{{ route('productos.index') }}" class="btn btn-primary btn-lg w-100 mb-3">
                📦 Gestionar Productos
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('ventas.index') }}" class="btn btn-success btn-lg w-100 mb-3">
                💰 Gestionar Ventas
            </a>
        </div>
    </div>
</div>
@endsection
