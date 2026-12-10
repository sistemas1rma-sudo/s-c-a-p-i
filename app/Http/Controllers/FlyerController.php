<?php

namespace App\Http\Controllers;

use App\Models\FichaMarketing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Creador de flyers de Marketing (antes "RMA Creative Studio").
 * Se dibuja en el navegador (canvas) y se descarga en PNG; opcionalmente se llena con una ficha propia.
 */
class FlyerController extends Controller
{
    public function index(Request $request)
    {
        abort_unless(Auth::user()?->puedeOperarMarketing(), 403);

        $fichas = FichaMarketing::orderByDesc('updated_at')->limit(100)->get(['id', 'nombre', 'zona']);
        $ficha = $request->filled('ficha') ? FichaMarketing::find($request->integer('ficha')) : null;

        $datos = null;
        if ($ficha) {
            $num = fn ($n) => rtrim(rtrim(number_format((float) $n, 2, '.', ','), '0'), '.');
            $caracteristicas = array_values(array_filter([
                $ficha->recamaras ? $ficha->recamaras . ' habitaciones' : null,
                ($ficha->banos !== null && $ficha->banos !== '') ? $num($ficha->banos) . ' baños' : null,
                $ficha->estacionamientos ? $ficha->estacionamientos . ' estacionamiento(s)' : null,
                $ficha->construccion_m2 ? $num($ficha->construccion_m2) . ' m² de construcción' : null,
                $ficha->terreno_m2 ? $num($ficha->terreno_m2) . ' m² de terreno' : null,
            ]));
            $caracteristicas = array_merge(array_slice($ficha->lineas('caracteristicas'), 0, 3), $caracteristicas);

            $datos = [
                'tipo' => in_array($ficha->tipo_inmueble, ['Local', 'Otro'], true) ? ($ficha->tipo_inmueble === 'Local' ? 'Local comercial' : 'Inmueble') : $ficha->tipo_inmueble,
                'op' => $ficha->operacion,
                'price' => (string) (int) round((float) $ficha->precio),
                'tag' => $ficha->zona ? mb_substr($ficha->zona . ($ficha->incluye_mantenimiento === 'Sí' ? ' · Incluye mantenimiento' : ''), 0, 65) : '',
                'f1' => mb_substr($caracteristicas[0] ?? '', 0, 32),
                'f2' => mb_substr($caracteristicas[1] ?? '', 0, 32),
                'f3' => mb_substr($caracteristicas[2] ?? '', 0, 32),
                'fotos' => array_slice(array_map(fn ($r) => $ficha->urlFoto($r), $ficha->fotosOrdenadas()), 0, 3),
            ];
        }

        return view('marketing.flyers.index', compact('fichas', 'ficha', 'datos'));
    }
}
