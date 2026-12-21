<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\File;
use App\Models\Peticione;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminPeticionesController extends Controller
{
    // Listado de todas las peticiones (pendientes y aceptadas)
    public function index()
    {
        try {
            $peticiones = Peticione::with('categoria', 'user', 'files')
                ->orderBy('created_at', 'desc')
                ->paginate(5);
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage());
        }
        return view('admin.peticiones.index', compact('peticiones'));
    }

    // Detalle de una petición
    public function show($id)
    {
        try {
            $peticion = Peticione::findOrFail($id);
        } catch (\Exception $exception) {
            return back()->withError('La petición no existe');
        }
        return view('admin.peticiones.show', compact('peticion'));
    }

    // Formulario de nueva petición
    public function create()
    {
        $categorias = Categoria::all();
        return view('admin.peticiones.edit-add', compact('categorias'));
    }

    // Guardar nueva petición
    public function store(Request $request)
    {
        $request->validate($this->reglas(true), $this->mensajes());

        try {
            $peticion = new Peticione($request->only('titulo', 'descripcion', 'destinatario'));
            $peticion->categoria()->associate(Categoria::findOrFail($request->input('categoria')));
            $peticion->user()->associate(Auth::user());
            $peticion->firmantes = 0;
            $peticion->estado = 'pendiente';
            $peticion->save();
            $this->subirImagenes($request, $peticion->id);
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }
        return redirect()->route('admin.peticiones.index')->with('success', 'Petición creada');
    }

    // Formulario de edición con las categorías
    public function edit($id)
    {
        try {
            $peticion = Peticione::findOrFail($id);
            $categorias = Categoria::all();
        } catch (\Exception $exception) {
            return back()->withError('La petición no existe');
        }
        return view('admin.peticiones.edit-add', compact('peticion', 'categorias'));
    }

    // Actualizar petición (las imágenes nuevas sustituyen a las anteriores)
    public function update(Request $request, $id)
    {
        $request->validate($this->reglas(false), $this->mensajes());

        try {
            $peticion = Peticione::findOrFail($id);
            $peticion->fill($request->only('titulo', 'descripcion', 'destinatario'));
            $peticion->categoria()->associate(Categoria::findOrFail($request->input('categoria')));
            $peticion->save();

            if ($request->hasFile('file')) {
                $this->borrarImagenes($peticion);
                $this->subirImagenes($request, $peticion->id);
            }
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }
        return redirect()->route('admin.peticiones.index')->with('success', 'Petición actualizada');
    }

    // Borrar petición (no si está firmada)
    public function delete($id)
    {
        try {
            $peticion = Peticione::findOrFail($id);
            if ($peticion->firmas()->exists()) {
                return back()->withError('No se puede borrar una petición que ya está firmada');
            }
            $this->borrarImagenes($peticion);
            $peticion->delete();
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage());
        }
        return redirect()->route('admin.peticiones.index')->with('success', 'Petición borrada');
    }

    // Cambiar estado entre pendiente y aceptada
    public function cambiarEstado($id)
    {
        try {
            $peticion = Peticione::findOrFail($id);
            $peticion->estado = $peticion->estado == 'aceptada' ? 'pendiente' : 'aceptada';
            $peticion->save();
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage());
        }
        return back()->with('success', 'Estado cambiado a ' . $peticion->estado);
    }

    // Reglas de validación
    private function reglas($nueva)
    {
        return [
            'titulo' => 'required|max:255',
            'descripcion' => 'required',
            'destinatario' => 'required',
            'categoria' => 'required|exists:categoria,id',
            'file' => ($nueva ? 'required' : 'nullable') . '|array',
            'file.*' => 'image|max:5120',
        ];
    }

    // Mensajes de validación
    private function mensajes()
    {
        return [
            'titulo.required' => 'El título es obligatorio',
            'descripcion.required' => 'La descripción es obligatoria',
            'destinatario.required' => 'El destinatario es obligatorio',
            'categoria.required' => 'Elige una categoría',
            'file.required' => 'Sube al menos una imagen',
            'file.*.image' => 'Los archivos tienen que ser imágenes',
            'file.*.max' => 'Cada imagen puede pesar como máximo 5 MB',
        ];
    }

    // Subir una o varias imágenes a public/imagenes/peticiones
    private function subirImagenes(Request $request, $peticione_id)
    {
        foreach ($request->file('file', []) as $file) {
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('imagenes/peticiones'), $filename);
            File::create([
                'name' => $filename,
                'file_path' => 'imagenes/peticiones/' . $filename,
                'peticione_id' => $peticione_id,
            ]);
        }
    }

    // Borrar las imágenes de una petición (disco y tabla files)
    private function borrarImagenes(Peticione $peticion)
    {
        foreach ($peticion->files as $file) {
            $ruta = public_path($file->file_path);
            if (is_file($ruta)) {
                unlink($ruta);
            }
            $file->delete();
        }
    }
}
