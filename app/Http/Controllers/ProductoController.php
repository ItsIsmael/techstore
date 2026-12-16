<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = Producto::orderBy('id', 'desc')->get();
        return view('productos.index', compact('productos'));
    }

    public function create()
    {
        return view('productos.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'codigo'    => 'required|string|max:20|unique:productos,codigo',
            'nombre'    => 'required|string|max:100',
            'categoria' => 'required|string|max:50',
            'precio'    => 'required|numeric|gt:0',
            'stock'     => 'required|integer|min:0',
            'estado'    => 'required|boolean',
        ]);

        Producto::create($datos);

        return redirect()->route('productos.index')
            ->with('success', 'Producto registrado correctamente.');
    }

    public function show(Producto $producto)
    {
        return redirect()->route('productos.index');
    }

    public function edit(Producto $producto)
    {
        return view('productos.edit', compact('producto'));
    }

    public function update(Request $request, Producto $producto)
    {
        $datos = $request->validate([
            'codigo'    => ['required', 'string', 'max:20', Rule::unique('productos', 'codigo')->ignore($producto->id)],
            'nombre'    => 'required|string|max:100',
            'categoria' => 'required|string|max:50',
            'precio'    => 'required|numeric|gt:0',
            'stock'     => 'required|integer|min:0',
            'estado'    => 'required|boolean',
        ]);

        $producto->update($datos);

        return redirect()->route('productos.index')
            ->with('success', 'Producto actualizado correctamente.');
    }

    public function destroy(Producto $producto)
    {
        $producto->delete();

        return redirect()->route('productos.index')
            ->with('success', 'Producto eliminado correctamente.');
    }
}