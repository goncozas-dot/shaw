<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductoRequest;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Proveedor;
use App\Services\InventarioService;

class ProductoController extends Controller
{
    protected $inventario;

    public function __construct(InventarioService $inventario)
    {
        $this->inventario = $inventario;
    }

    public function index()
    {
        $productos = Producto::with(['categoria', 'proveedor'])->paginate(10);
        return view('productos.index', compact('productos'));
    }

    public function create()
{
    $categorias = Categoria::all();
    $proveedores = Proveedor::all();

   

    return view('productos.create', compact('categorias', 'proveedores'));
}

    public function store(ProductoRequest $request)
    {
        $data = $request->validated();
        if ($request->hasFile('imagen')) {
            $data['imagen'] = $this->inventario->subirImagen($request->file('imagen'));
        }
        Producto::create($data);

        return redirect()->route('productos.index')->with('success', 'Producto creado correctamente.');
    }

    public function edit(Producto $producto)
    {
        $categorias = Categoria::all();
        $proveedores = Proveedor::all();
        return view('productos.edit', compact('producto', 'categorias', 'proveedores'));
    }

    public function update(ProductoRequest $request, Producto $producto)
    {
        $data = $request->validated();
        if ($request->hasFile('imagen')) {
            $data['imagen'] = $this->inventario->subirImagen($request->file('imagen'));
        }
        $producto->update($data);

        return redirect()->route('productos.index')->with('success', 'Producto actualizado correctamente.');
    }

    public function destroy(Producto $producto)
    {
        $producto->delete();
        return redirect()->route('productos.index')->with('success', 'Producto eliminado.');
    }
}
