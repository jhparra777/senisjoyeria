<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Database\Seeder;

class ColeccionesSeeder extends Seeder
{
    /** Importa public/data/colecciones.json una sola vez (si no hay productos aún). */
    public function run(): void
    {
        $file = public_path('data/colecciones.json');

        if (Producto::exists() || ! is_file($file)) {
            return;
        }

        $data = json_decode(file_get_contents($file), true) ?: [];

        $ordenCat = 0;
        foreach ($data as $nombre => $items) {
            $categoria = Categoria::firstOrCreate(['nombre' => $nombre], ['orden' => $ordenCat++]);

            foreach ($items as $i => $item) {
                Producto::create([
                    'categoria_id' => $categoria->id,
                    'titulo'       => $item['titulo'],
                    'imagen'       => $item['ruta'],      // ruta pública, p. ej. /img/producto5.jpeg
                    'precio'       => $item['precio'] ?? 0,
                    'material'     => $item['material'] ?? null,
                    'descripcion'  => $item['descripcion'] ?? null,
                    'orden'        => $i,
                    'activo'       => true,
                ]);
            }
        }
    }
}
