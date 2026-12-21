<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\Request;

class AdminCategoriasController extends Controller
{
    // Listado de categorías
    public function index()
    {
        try {
            $categorias = Categoria::orderBy('nombre')->paginate(5);
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage());
        }
        return view('admin.categorias.index', compact('categorias'));
    }

    // Formulario de nueva categoría
    public function create()
    {
        return view('admin.categorias.edit-add');
    }

    // Guardar nueva categoría
    public function store(Request $request)
    {
        $request->validate(['nombre' => 'required|max:255|unique:categoria,nombre'], $this->mensajes());

        try {
            Categoria::create($request->only('nombre'));
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }
        return redirect()->route('admin.categorias.index')->with('success', 'Categoría creada');
    }

    // Formulario de edición
    public function edit($id)
    {
        try {
            $categoria = Categoria::findOrFail($id);
        } catch (\Exception $exception) {
            return back()->withError('La categoría no existe');
        }
        return view('admin.categorias.edit-add', compact('categoria'));
    }

    // Actualizar categoría
    public function update(Request $request, $id)
    {
        $request->validate(['nombre' => 'required|max:255|unique:categoria,nombre,' . $id], $this->mensajes());

        try {
            $categoria = Categoria::findOrFail($id);
            $categoria->update($request->only('nombre'));
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }
        return redirect()->route('admin.categorias.index')->with('success', 'Categoría actualizada');
    }

    // Borrar categoría (no si tiene peticiones)
    public function delete($id)
    {
        try {
            $categoria = Categoria::findOrFail($id);
            if ($categoria->peticiones()->exists()) {
                return back()->withError('No se puede borrar una categoría con peticiones asociadas');
            }
            $categoria->delete();
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage());
        }
        return redirect()->route('admin.categorias.index')->with('success', 'Categoría borrada');
    }

    // Mensajes de validación
    private function mensajes()
    {
        return [
            'nombre.required' => 'El nombre es obligatorio',
            'nombre.unique' => 'Ya existe una categoría con ese nombre',
        ];
    }
}
