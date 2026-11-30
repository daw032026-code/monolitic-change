<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

// Seeder que crea las categorías iniciales de las peticiones.
// Hace falta porque para crear una petición hay que elegir una categoría.
class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            'Medio ambiente',
            'Educación',
            'Sanidad',
            'Derechos humanos',
            'Animales',
            'Transporte',
        ];

        foreach ($categorias as $nombre) {
            // firstOrCreate: solo la crea si no existe ya (así no se duplican al reiniciar)
            Categoria::firstOrCreate(['nombre' => $nombre]);
        }
    }
}
