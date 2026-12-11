<?php

namespace App\Http\Controllers;

use App\Models\Landing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

/**
 * Parte pública de las landing pages: la página /p/{slug}, sus archivos
 * y el antiguo endpoint de prospectos (desactivado: ahora se usa WhatsApp + IncrementaCRM).
 */
class LandingPublicaController extends Controller
{
    private const CORS = [
        'Access-Control-Allow-Origin' => '*',
        'Access-Control-Allow-Methods' => 'POST, OPTIONS',
        'Access-Control-Allow-Headers' => 'Content-Type, Accept',
        'Access-Control-Max-Age' => '86400',
    ];

    public function mostrar(Landing $landing)
    {
        abort_unless($landing->publicada, 404);

        return response()
            ->view('landings.publica', LandingController::datosVista($landing, 'publica'))
            ->header('X-Robots-Tag', 'index, follow');
    }

    public function media(Landing $landing, string $archivo)
    {
        $esMarketing = Auth::user()?->puedeOperarMarketing();
        abort_unless($landing->publicada || $esMarketing, 404);

        $ruta = $landing->rutaDeArchivo($archivo);
        $disco = Storage::disk(Landing::DISCO);
        abort_unless($ruta && $disco->exists($ruta), 404);

        return response()->file($disco->path($ruta), [
            'Cache-Control' => ($landing->publicada ? 'public' : 'private') . ', max-age=86400',
        ]);
    }

    public function opciones()
    {
        return response('', 204, self::CORS);
    }

    /**
     * Antiguo formulario de prospectos (desactivado por leads falsos).
     * Las landings ahora abren WhatsApp y registran el clic en IncrementaCRM.
     * Se responde 410 para que las landings exportadas antes del cambio no guarden nada.
     */
    public function registrarProspecto(Request $request, string $slug)
    {
        return response()->json([
            'error' => 'Este formulario ya no está disponible. Escríbenos por WhatsApp.',
        ], 410, self::CORS);
    }
}
