<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoriaController extends Controller
{
    public function index(): View
    {
        return view('admin.categorias.index', [
            'categorias' => Categoria::withCount('productos')->orderBy('orden')->orderBy('nombre')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:80', 'unique:categorias,nombre'],
            'orden'  => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);
        $data['orden'] = $data['orden'] ?? 0;

        Categoria::create($data);

        return back()->with('ok', 'Categoría creada.');
    }

    public function update(Request $request, Categoria $categoria): RedirectResponse
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:80', Rule::unique('categorias', 'nombre')->ignore($categoria->id)],
            'orden'  => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);
        $data['orden'] = $data['orden'] ?? 0;

        $categoria->update($data);

        return back()->with('ok', 'Categoría actualizada.');
    }

    public function destroy(Categoria $categoria): RedirectResponse
    {
        if ($categoria->productos()->exists()) {
            return back()->withErrors(['categoria' => 'No puedes eliminar una categoría que tiene productos. Muévelos o elimínalos primero.']);
        }

        $categoria->delete();

        return back()->with('ok', 'Categoría eliminada.');
    }
}
