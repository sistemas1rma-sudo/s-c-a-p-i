<?php

namespace App\Http\Controllers;

use App\Models\Landing;
use App\Models\LandingLead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

/**
 * Parte pública de las landing pages: la página /p/{slug}, sus archivos
 * y el registro de prospectos (también desde landings exportadas a Hostinger).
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

    /** Recibe el formulario de la landing. Responde JSON y admite envíos desde otros dominios (CORS). */
    public function registrarProspecto(Request $request, string $slug)
    {
        $landing = Landing::where('slug', $slug)->where('publicada', true)->first();
        if (! $landing) {
            return response()->json(['error' => 'Esta propiedad ya no está disponible.'], 404, self::CORS);
        }

        // Campo trampa para bots: si viene lleno, se responde "ok" sin guardar
        if (filled($request->input('empresa'))) {
            return response()->json(['ok' => true], 200, self::CORS);
        }

        $request->merge(['telefono' => preg_replace('/\D/', '', (string) $request->input('telefono'))]);
        $validador = Validator::make($request->all(), [
            'nombre' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'telefono' => ['required', 'regex:/^[0-9]{10,15}$/'],
            'email' => 'required|email|max:150',
            'consentimiento' => 'accepted',
        ], [
            'telefono.regex' => 'Introduce un número válido de 10 a 15 dígitos.',
            'consentimiento.accepted' => 'Necesitamos tu autorización para contactarte.',
            'email.email' => 'Revisa tu correo electrónico.',
            'required' => 'Completa todos los campos.',
        ]);
        if ($validador->fails()) {
            return response()->json(['error' => $validador->errors()->first()], 422, self::CORS);
        }

        LandingLead::create([
            'landing_id' => $landing->id,
            'landing_slug' => $landing->slug,
            'nombre' => trim($request->input('nombre')),
            'apellidos' => trim($request->input('apellidos')),
            'telefono' => $request->input('telefono'),
            'email' => mb_strtolower(trim($request->input('email'))),
            'consentimiento' => true,
            'operacion' => $landing->esRenta() ? 'Renta' : 'Venta',
            'tipo_inmueble' => $landing->titulo,
            'origen_url' => mb_substr((string) ($request->headers->get('referer') ?: $landing->urlPublica()), 0, 255),
            'ip' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 255),
        ]);

        return response()->json(['ok' => true], 201, self::CORS);
    }
}
