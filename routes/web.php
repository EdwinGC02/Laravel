<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\FormController;

Route::get('/form', [FormController::class, 'create']);
Route::post('/form', [FormController::class, 'store'])->name('form.store');

use App\Http\Controllers\GameController;
/*
|---------------------------------------------------------------------
|Ruta para mostrar el juego
|---------------------------------------------------------------------
| Cuando el usuario entra a /ppt por GET, se llama al método "index"
| del GameController, el cual simplemente devuelve la vista del juego
| (es decir, muestra los botones piedra, papel y tijeras)
*/
Route::get('ppt', [GameController::class, 'index']);
/*
|--------------------------------------------------------------------
|Ruta que procesa la jugada
|--------------------------------------------------------------------
| En esta ruta se recibe el formulario POST desde el juego.
| Llama al método "play" del GameController, que compara la jugada del
| usuario con la de la PC y devuelve el resultado. Se usa "ppt.play"
| como nombre simbólico de la ruta para referenciarla desde el formulario.
*/
Route::post('ppt', [GameController::class, 'play'])->name('ppt.play');

// CRUD

// use Illuminate\Support\Facades\Route; siempre y cuando no se haya agregado antes

use App\Http\Controllers\CrudController;

// Rutas para las vistas Blade de Crud (usuarios)
Route::get('/usuarios', [CrudController::class, 'vistaIndex'])->name('usuarios.index');
Route::get('/usuarios/create', [CrudController::class, 'create'])->name('usuarios.create');
Route::post('/usuarios', [CrudController::class, 'storeWeb'])->name('usuarios.store');
Route::get('/usuarios/{codigo}/edit', [CrudController::class, 'edit'])->name('usuarios.edit');
Route::put('/usuarios/{codigo}', [CrudController::class, 'updateWeb'])->name('usuarios.update');
Route::delete('/usuarios/{codigo}', [CrudController::class, 'destroyWeb'])->name('usuarios.destroy');

// Rutas del programa de Inventario (Venta de productos)

use App\Http\Controllers\InventarioController;

Route::get('/menu', [InventarioController::class, 'menu'])->name('inventario.menu');

// Productos (web)
Route::get('/productos', [InventarioController::class, 'vistaProductos'])->name('productos.index');
Route::get('/productos/create', [InventarioController::class, 'createProducto'])->name('productos.create');
Route::post('/productos', [InventarioController::class, 'storeProductoWeb'])->name('productos.store');
Route::get('/productos/{codigo}/edit', [InventarioController::class, 'editProducto'])->name('productos.edit');
Route::put('/productos/{codigo}', [InventarioController::class, 'updateProductoWeb'])->name('productos.update');
Route::delete('/productos/{codigo}', [InventarioController::class, 'destroyProductoWeb'])->name('productos.destroy');

// Ventas (web)
Route::get('/ventas', [InventarioController::class, 'vistaVentas'])->name('ventas.index');
Route::get('/ventas/create', [InventarioController::class, 'createVenta'])->name('ventas.create');
Route::post('/ventas', [InventarioController::class, 'storeVentaWeb'])->name('ventas.store');
