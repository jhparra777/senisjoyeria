<?php

namespace App\Http\Controllers;

use App\Mail\ContactoMail;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactoController extends Controller
{
    public function enviar(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'nombre'  => ['required', 'string', 'max:100'],
            'email'   => ['required', 'email', 'max:150'],
            'mensaje' => ['required', 'string', 'max:2000'],
        ]);

        try {
            Mail::to(config('services.contacto.destino'))->send(new ContactoMail($datos));
        } catch (\Throwable $e) {
            Log::error('Error enviando correo de contacto: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'No se pudo enviar el mensaje. Inténtalo de nuevo más tarde.',
            ], 500);
        }

        return response()->json(['success' => true]);
    }
}
