<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CategoriaController extends Controller
{
    public function index(){
        $categorias = Categoria::all();
        return response()->json($categorias);
    }

    public function store(Request $request){
        $categoria = new Categoria();
        $nombre = $this->validateNombre($request);
        if($nombre->fails()){
            return response()->json($nombre->errors(), 422);
        }

        $categoria = Categoria::create($nombre->validate());
        return response()->json(['message'=>'Categoria Created', 'data'=>$categoria]);
    }

    public function show($id){
        $categoria = Categoria::findOrfail($id);
        return response()->json(['message'=>'Categoria Show', 'data'=>$categoria]);
    }

    public function validateNombre(Request $request){
        return Validator::make(request()->all(), [
            'nombre' => 'required|string|max:25',
        ]);
    }

    public function listPeticiones($id){
        $categoria = Categoria::findOrfail($id);
        $peticiones = $categoria->peticiones;
        return response()->json(['message'=>'Peticiones de la categoria', 'data'=>$peticiones]);
    }
}
