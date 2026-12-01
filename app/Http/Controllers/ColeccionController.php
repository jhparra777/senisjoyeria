<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\JsonResponse;

/**
 * Entrega las colecciones públicas con el mismo formato del antiguo colecciones.json,
 * así el front de la landing no cambia.
 */
class ColeccionController extends Controller
{
    public function index(): JsonResponse
    {
        $data = Categoria::with(['productos' => fn ($q) => $q
                ->where('activo', true)->orderBy('orden')->orderBy('id')])
            ->orderBy('orden')->orderBy('id')
            ->get()
            ->filter(fn ($c) => $c->productos->isNotEmpty())
            ->mapWithKeys(fn ($c) => [
                $c->nombre => $c->productos->map(fn ($p) => [
                    'titulo'        => $p->titulo,
                    'nombre_imagen' => basename($p->imagen),
                    'ruta'          => $p->imagen_url,
                    'precio'        => (float) $p->precio,
                    'material'      => $p->material,
                    'descripcion'   => $p->descripcion,
                ])->values(),
            ]);

        return response()->json($data);
    }
}
