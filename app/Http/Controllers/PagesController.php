<?php

namespace App\Http\Controllers;

use App\Models\Peticione;

class PagesController extends Controller
{
    // Portada con las últimas peticiones aceptadas
    public function home()
    {
        try {
            $peticiones = Peticione::where('estado', 'aceptada')
                ->orderBy('created_at', 'desc')
                ->take(4)
                ->get();
        } catch (\Exception $exception) {
            $peticiones = collect();
        }
        return view('pages.home', compact('peticiones'));
    }
}
