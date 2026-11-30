<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VoyagerUsersController extends Controller
{
    // Peticiones firmadas por el usuario logueado
    public function peticionesFirmadas(Request $request)
    {
        try {
            $usuario = User::findOrFail(Auth::id());
            $peticiones = $usuario->firmas()->orderBy('peticione_user.created_at', 'desc')->paginate(5);
        } catch (\Exception $exception) {
            return back()->withError($exception->getMessage());
        }
        $titulo = 'Mis firmas';
        return view('peticiones.index', compact('peticiones', 'titulo'));
    }
}
