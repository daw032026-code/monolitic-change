<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\File;
use App\Models\Peticione;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;

class PeticioneController extends Controller implements HasMiddleware
{
    // Solo index y show sin login
    public static function middleware(): array
    {
        return [
            new Middleware('auth', except: ['index', 'show']),
        ];
    }

    // Listado de peticiones aceptadas
    public function index(Request $request)
    {
        try {
            $peticiones = Peticione::where('estado', 'aceptada')
                ->orderBy('created_at', 'desc')
                ->paginate(5);
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage());
        }
        $titulo = 'Peticiones populares';
        return view('peticiones.index', compact('peticiones', 'titulo'));
    }

    // Mis peticiones
    public function listMine(Request $request)
    {
        try {
            $peticiones = Peticione::where('user_id', Auth::id())
                ->orderBy('created_at', 'desc')
                ->paginate(5);
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage());
        }
        $titulo = 'Mis peticiones';
        $propias = true;
        return view('peticiones.index', compact('peticiones', 'titulo', 'propias'));
    }

    // Detalle de una petición
    public function show(Request $request, $id)
    {
        try {
            $peticion = Peticione::findOrFail($id);
        } catch (\Exception $exception) {
            return back()->withError('La petición no existe');
        }
        return view('peticiones.show', compact('peticion'));
    }

    // Formulario de nueva petición
    public function create(Request $request)
    {
        try {
            $categorias = Categoria::all();
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage());
        }
        return view('peticiones.edit-add', compact('categorias'));
    }

    // Guardar nueva petición
    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|max:255',
            'descripcion' => 'required',
            'destinatario' => 'required',
            'categoria' => 'required|exists:categoria,id',
            'file' => 'required|image|max:5120',
        ], $this->mensajes());

        try {
            $categoria = Categoria::findOrFail($request->input('categoria'));
            $peticion = new Peticione($request->only('titulo', 'descripcion', 'destinatario'));
            $peticion->categoria()->associate($categoria);
            $peticion->user()->associate(Auth::user());
            $peticion->firmantes = 0;
            $peticion->estado = 'pendiente';

            if ($peticion->save() && $this->fileUpload($request, $peticion->id)) {
                return redirect()->route('peticiones.mine')->with('success', 'Petición creada. Está pendiente de aprobación.');
            }
            return back()->withError('Error creando la petición')->withInput();
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }
    }

    // Formulario de edición
    public function edit(Request $request, $id)
    {
        try {
            $peticion = Peticione::findOrFail($id);
            if ($peticion->user_id != Auth::id()) {
                return back()->withError('Solo puedes editar tus peticiones');
            }
            $categorias = Categoria::all();
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage());
        }
        return view('peticiones.edit-add', compact('peticion', 'categorias'));
    }

    // Actualizar petición
    public function update(Request $request, $id)
    {
        $request->validate([
            'titulo' => 'required|max:255',
            'descripcion' => 'required',
            'destinatario' => 'required',
            'categoria' => 'required|exists:categoria,id',
            'file' => 'nullable|image|max:5120',
        ], $this->mensajes());

        try {
            $peticion = Peticione::findOrFail($id);
            if ($peticion->user_id != Auth::id()) {
                return back()->withError('Solo puedes editar tus peticiones');
            }
            $peticion->fill($request->only('titulo', 'descripcion', 'destinatario'));
            $peticion->categoria()->associate(Categoria::findOrFail($request->input('categoria')));
            $peticion->save();

            if ($request->hasFile('file')) {
                $this->borrarFicheros($peticion);
                $this->fileUpload($request, $peticion->id);
            }
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }
        return redirect()->route('peticiones.mine')->with('success', 'Petición actualizada');
    }

    // Borrar petición
    public function destroy(Request $request, $id)
    {
        try {
            $peticion = Peticione::findOrFail($id);
            if ($peticion->user_id != Auth::id()) {
                return back()->withError('Solo puedes borrar tus peticiones');
            }
            if($peticion->firmas()->count() > 0){
                return back()->withError('No puedes borrar una petición con firmas');
            }
            $this->borrarFicheros($peticion);
            $peticion->firmas()->detach();
            $peticion->delete();
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage());
        }
        return redirect()->route('peticiones.mine')->with('success', 'Petición borrada');
    }

    // Firmar petición (una vez por usuario)
    public function firmar(Request $request, $id)
    {
        try {
            $peticion = Peticione::findOrFail($id);
            $user = Auth::user();
            if ($peticion->firmas()->where('user_id', $user->id)->exists()) {
                return back()->withError('Ya has firmado esta petición');
            }
            $peticion->firmas()->attach($user->id);
            $peticion->firmantes = $peticion->firmantes + 1;
            $peticion->save();
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage());
        }
        return back()->with('success', 'Has firmado la petición');
    }

    // Subir imagen a public/imagenes/peticiones y guardarla en files
    public function fileUpload(Request $req, $peticione_id = null)
    {
        $file = $req->file('file');
        if (!$file) {
            return null;
        }
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('imagenes/peticiones'), $filename);

        return File::create([
            'name' => $filename,
            'file_path' => 'imagenes/peticiones/' . $filename,
            'peticione_id' => $peticione_id,
        ]);
    }

    // Mensajes de validación
    private function mensajes()
    {
        return [
            'titulo.required' => 'El título es obligatorio',
            'titulo.max' => 'El título no puede tener más de 255 caracteres',
            'descripcion.required' => 'Explica la causa de tu petición',
            'destinatario.required' => 'Indica a quién va dirigida',
            'categoria.required' => 'Elige una categoría',
            'categoria.exists' => 'La categoría no existe',
            'file.required' => 'Sube una foto para tu petición',
            'file.image' => 'El archivo tiene que ser una imagen',
            'file.max' => 'La imagen no puede pesar más de 10 MB',
        ];
    }

    // Borrar imágenes de una petición
    private function borrarFicheros(Peticione $peticion)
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
