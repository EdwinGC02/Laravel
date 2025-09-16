<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Venta;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class InventarioController extends Controller
{
    // Menú principal
    public function menu()
    {
        return view('inventario.menu');
    }
    
    // ================== API (JSON) ==================
    // ------------------ PRODUCTOS -------------------

    public function indexProductos()
    {
        return response()->json(Producto::all());
    }

    public function storeProducto(Request $request)
    {
        $request->validate([
            'codigo' => 'required|unique:productos,codigo',
            'nombre' => 'required|string|max:255',
            'cantidad' => 'required|integer|min:0',
            'precio' => 'required|numeric|min:0',
        ]);

        $producto = Producto::create($request->all());
        return response()->json($producto, 201);
    }

    public function showProducto($codigo)
    {
        $producto = Producto::findOrFail($codigo);
        return response()->json($producto);
    }

    public function updateProducto(Request $request, $codigo)
    {
        $producto = Producto::findOrFail($codigo);

        $request->validate([
            'nombre' => 'required|string|max:255',
            'cantidad' => 'required|integer|min:0',
            'precio' => 'required|numeric|min:0',
        ]);

        $producto->update($request->all());
        return response()->json($producto);
    }

    public function destroyProducto($codigo)
    {
        try {
            $producto = Producto::findOrFail($codigo);
            $producto->delete();
            return response()->json(null, 204);
        } catch (QueryException $e) {
            if ($e->getCode() === '23503') {
                return response()->json(['error' => 'No se puede eliminar este producto porque tiene ventas asociadas.'], 400);
            }
            return response()->json(['error' => 'Error al intentar eliminar el producto.'], 500);
        }
    }

    // ------------------- VENTAS ---------------------

    public function indexVentas()
    {
        $ventas = Venta::with('producto')->get();
        return response()->json($ventas);
    }

    public function storeVenta(Request $request)
    {
        $producto = Producto::findOrFail($request->producto_id);

        if ($producto->cantidad < $request->cantidad_vendida) {
            return response()->json(['error' => '⚠️ Stock insuficiente, solo hay ' . $producto->cantidad . ' unidades disponibles.'], 400);
        }

        $precioUnitario = $producto->precio;
        $total = $precioUnitario * $request->cantidad_vendida;

        $producto->cantidad -= $request->cantidad_vendida;
        $producto->save();

        $venta = Venta::create([
            'producto_id' => $request->producto_id,
            'cantidad_vendida' => $request->cantidad_vendida,
            'precio_unitario' => $precioUnitario,
            'total' => $total,
            'fecha' => now(),
        ]);

        return response()->json($venta, 201);
    }

    public function showVenta($id)
    {
        $venta = Venta::with('producto')->findOrFail($id);
        return response()->json($venta);
    }

    // ================== VISTAS (Blade) ==================
    // ------------------ PRODUCTOS ----------------------

    public function vistaProductos()
    {
        $productos = Producto::all();
        return view('inventario.productos.index', compact('productos'));
    }

    public function createProducto()
    {
        return view('inventario.productos.create');
    }

    public function storeProductoWeb(Request $request)
    {
        try {
            $request->validate([
                'codigo' => 'required|unique:productos,codigo',
                'nombre' => 'required|string|max:255',
                'cantidad' => 'required|integer|min:0',
                'precio' => 'required|numeric|min:0',
            ], [
                'codigo.unique' => '⚠️ El código ya está registrado en otro producto.',
            ]);

            Producto::create($request->all());

            return redirect()->route('productos.index')->with('success', '✅ Producto creado correctamente');
        } catch (QueryException $e) {
            return redirect()->back()
                ->withErrors(['error' => '❌ Ocurrió un problema al guardar el producto.'])
                ->withInput();
        }
    }

    public function editProducto($codigo)
    {
        $producto = Producto::findOrFail($codigo);
        return view('inventario.productos.edit', compact('producto'));
    }

    public function updateProductoWeb(Request $request, $codigo)
    {
        $producto = Producto::findOrFail($codigo);

        $request->validate([
            'nombre' => 'required|string|max:255',
            'cantidad' => 'required|integer|min:0',
            'precio' => 'required|numeric|min:0',
        ]);

        $producto->update($request->all());
        return redirect()->route('productos.index')->with('success', 'Producto actualizado correctamente');
    }

    public function destroyProductoWeb($codigo)
    {
        try {
            $producto = Producto::findOrFail($codigo);
            $producto->delete();
            return redirect()->route('productos.index')
                ->with('success', 'Producto eliminado correctamente');
        } catch (QueryException $e) {
            if ($e->getCode() === '23503') {
                return redirect()->route('productos.index')
                    ->with('error', 'No se puede eliminar este producto porque tiene ventas asociadas.');
            }

            return redirect()->route('productos.index')
                ->with('error', 'Ocurrió un error al intentar eliminar el producto.');
        }
    }

    // ------------------ VENTAS -----------------------

    public function vistaVentas()
    {
        $ventas = Venta::with('producto')->get();
        return view('inventario.ventas.index', compact('ventas'));
    }

    public function createVenta()
    {
        $productos = Producto::all();
        return view('inventario.ventas.create', compact('productos'));
    }

    public function storeVentaWeb(Request $request)
    {
        $producto = Producto::findOrFail($request->producto_id);

        if ($producto->cantidad < $request->cantidad_vendida) {
            return redirect()->back()
                ->with('error', '⚠️ Stock insuficiente, solo hay ' . $producto->cantidad . ' unidades disponibles.')
                ->withInput();
        }

        $precioUnitario = $producto->precio;
        $total = $precioUnitario * $request->cantidad_vendida;

        $producto->cantidad -= $request->cantidad_vendida;
        $producto->save();

        Venta::create([
            'producto_id' => $request->producto_id,
            'cantidad_vendida' => $request->cantidad_vendida,
            'precio_unitario' => $precioUnitario,
            'total' => $total,
            'fecha' => now(),
        ]);

        return redirect()->route('ventas.index')->with('success', '✅ Venta registrada correctamente');
    }
}
