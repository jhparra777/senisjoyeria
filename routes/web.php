<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ContactoController;

use App\Http\Controllers\Admin\CategoriaController;
use App\Http\Controllers\Admin\ProductoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ColeccionController;

use Illuminate\Support\Facades\Storage;

Route::get('/', [LandingController::class, 'index'])->name('inicio');
Route::get('/nuestra-familia', [LandingController::class, 'familia'])->name('familia');
Route::get('/nuestras-empresas', [LandingController::class, 'empresas'])->name('empresas');
Route::post('/contacto/enviar', [ContactoController::class, 'enviar'])->name('contacto.enviar');


// Datos públicos de la landing (reemplaza public/data/colecciones.json)
Route::get('/colecciones.json', [ColeccionController::class, 'index'])->name('colecciones.json');


// Autenticación (máx. 5 intentos por minuto)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:5,1');
});
Route::post('/logout', [AuthController::class, 'destroy'])->middleware('auth')->name('logout');

// Panel de administración
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/productos');
    Route::resource('productos', ProductoController::class)->except('show');
    Route::resource('categorias', CategoriaController::class)->only(['index', 'store', 'update', 'destroy']);
});


//Route::get('colecciones.json', function () {
//    return response()->file(public_path('/colecciones.json'));
//})->name('colecciones.json');


Route::get('/storage/{path}', function (string $path) {
    abort_unless(Storage::disk('public')->exists($path), 404);
    return Storage::disk('public')->response($path);
})->where('path', '.*');

