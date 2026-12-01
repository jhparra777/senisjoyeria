<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductoController extends Controller
{
    public function index(Request $request): View
    {
        $categoriaId = $request->integer('categoria');

        $productos = Producto::with('categoria')
            ->when($categoriaId, fn ($q) => $q->where('categoria_id', $categoriaId))
            ->orderBy('categoria_id')->orderBy('orden')->orderBy('id')
            ->paginate(15)->withQueryString();

        return view('admin.productos.index', [
            'productos'   => $productos,
            'categorias'  => Categoria::orderBy('orden')->orderBy('nombre')->get(),
            'categoriaId' => $categoriaId,
        ]);
    }

    public function create(): View
    {
        return view('admin.productos.create', [
            'producto'   => new Producto(['activo' => true, 'orden' => 0]),
            'categorias' => Categoria::orderBy('orden')->orderBy('nombre')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, imagenObligatoria: true);

        $data['imagen'] = $request->file('imagen')->store('productos', 'public');

        Producto::create($data);

        return redirect()->route('admin.productos.index')->with('ok', 'Producto creado.');
    }

    public function edit(Producto $producto): View
    {
        return view('admin.productos.edit', [
            'producto'   => $producto,
            'categorias' => Categoria::orderBy('orden')->orderBy('nombre')->get(),
        ]);
    }

    public function update(Request $request, Producto $producto): RedirectResponse
    {
        $data = $this->validated($request, imagenObligatoria: false);

        if ($request->hasFile('imagen')) {
            $this->borrarImagen($producto);
            $data['imagen'] = $request->file('imagen')->store('productos', 'public');
        }

        $producto->update($data);

        return redirect()->route('admin.productos.index')->with('ok', 'Producto actualizado.');
    }

    public function destroy(Producto $producto): RedirectResponse
    {
        $this->borrarImagen($producto);
        $producto->delete();

        return redirect()->route('admin.productos.index')->with('ok', 'Producto eliminado.');
    }

    private function validated(Request $request, bool $imagenObligatoria): array
    {
        $data = $request->validate([
            'categoria_id' => ['required', 'exists:categorias,id'],
            'titulo'       => ['required', 'string', 'max:150'],
            'precio'       => ['required', 'numeric', 'min:0', 'max:99999999'],
            'material'     => ['nullable', 'string', 'max:150'],
            'descripcion'  => ['nullable', 'string', 'max:2000'],
            'orden'        => ['nullable', 'integer', 'min:0', 'max:9999'],
            'imagen'       => [$imagenObligatoria ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $data['activo'] = $request->boolean('activo');
        $data['orden']  = $data['orden'] ?? 0;
        unset($data['imagen']); // la ruta final se asigna después de guardar el archivo

        return $data;
    }

    /** Solo borra archivos subidos desde el panel; nunca los de public/img. */
    private function borrarImagen(Producto $producto): void
    {
        if ($producto->imagenSubida()) {
            // Storage::disk('public')->delete($producto->imagen);
            Storage::disk('public')->delete($producto->rutaStorage());
        }
    }
}
