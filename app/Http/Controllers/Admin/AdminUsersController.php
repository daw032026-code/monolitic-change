<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminUsersController extends Controller
{
    // Listado de usuarios
    public function index()
    {
        try {
            $users = User::orderBy('id')->paginate(5);
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage());
        }
        return view('admin.users.index', compact('users'));
    }

    // Formulario de nuevo usuario
    public function create()
    {
        return view('admin.users.edit-add');
    }

    // Guardar nuevo usuario
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|min:8',
            'role_id' => 'required|in:1,2',
        ], $this->mensajes());

        try {
            User::create([
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'password' => Hash::make($request->input('password')),
                'role_id' => $request->input('role_id'),
            ]);
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }
        return redirect()->route('admin.users.index')->with('success', 'Usuario creado');
    }

    // Formulario de edición
    public function edit($id)
    {
        try {
            $user = User::findOrFail($id);
        } catch (\Exception $exception) {
            return back()->withError('El usuario no existe');
        }
        return view('admin.users.edit-add', compact('user'));
    }

    // Actualizar usuario (la contraseña solo si se escribe una nueva)
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $id,
            'password' => 'nullable|min:8',
            'role_id' => 'required|in:1,2',
        ], $this->mensajes());

        try {
            $user = User::findOrFail($id);
            $user->fill($request->only('name', 'email', 'role_id'));
            if ($request->filled('password')) {
                $user->password = Hash::make($request->input('password'));
            }
            $user->save();
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }
        return redirect()->route('admin.users.index')->with('success', 'Usuario actualizado');
    }

    // Borrar usuario (no si ha firmado o creado peticiones)
    public function delete($id)
    {
        try {
            $user = User::findOrFail($id);
            if ($user->id == Auth::id()) {
                return back()->withError('No puedes borrar tu propio usuario');
            }
            if ($user->firmas()->exists()) {
                return back()->withError('No se puede borrar un usuario que ha firmado peticiones');
            }
            if ($user->peticiones()->exists()) {
                return back()->withError('No se puede borrar un usuario que ha creado peticiones');
            }
            $user->delete();
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage());
        }
        return redirect()->route('admin.users.index')->with('success', 'Usuario borrado');
    }

    // Mensajes de validación
    private function mensajes()
    {
        return [
            'name.required' => 'El nombre es obligatorio',
            'email.required' => 'El email es obligatorio',
            'email.email' => 'El email no es válido',
            'email.unique' => 'Ese email ya está registrado',
            'password.required' => 'La contraseña es obligatoria',
            'password.min' => 'La contraseña tiene que tener al menos 8 caracteres',
            'role_id.in' => 'Rol no válido',
        ];
    }
}
