<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Producto extends Model
{
    protected $fillable = [
        'categoria_id', 'titulo', 'imagen', 'precio',
        'material', 'descripcion', 'orden', 'activo',
    ];

    protected function casts(): array
    {
        return [
            'precio' => 'decimal:2',
            'activo' => 'boolean',
        ];
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    /** Ruta dentro del disco "public", o null si la imagen vive en public/ (p. ej. /img/x.jpg). */
    public function rutaStorage(): ?string
    {
        $path = ltrim($this->imagen, '/');

        return str_starts_with($path, 'productos/') ? $path : null;
    }

    public function imagenSubida(): bool
    {
        return $this->rutaStorage() !== null;
    }

    protected function imagenUrl(): Attribute
    {
        return Attribute::get(function () {
            if (str_starts_with($this->imagen, 'http')) {
                return $this->imagen;
            }

            $path = $this->rutaStorage();

            return $path ? '/storage/' . $path : $this->imagen;
        });
    }
}