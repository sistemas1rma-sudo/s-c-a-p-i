<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Lógica compartida para la galería de fotos de fichas y landings:
 * orden enviado por el formulario, portada, fotos a quitar y fotos nuevas.
 * Solo acepta rutas que ya pertenecen al registro (no se pueden borrar archivos ajenos).
 */
class GestorFotos
{
    public static function reglas(array $actuales, int $maximo): array
    {
        return [
            'fotos_nuevas' => 'nullable|array|max:' . $maximo,
            'orden' => 'nullable|array',
            'orden.*' => ['string', \Illuminate\Validation\Rule::in($actuales)],
            'quitar' => 'nullable|array',
            'quitar.*' => ['string', \Illuminate\Validation\Rule::in($actuales)],
            'portada' => 'nullable|string',
        ];
    }

    /** Devuelve la nueva lista de fotos (la primera es la portada) y borra del disco las quitadas. */
    public static function aplicar(Request $request, array $actuales, string $carpeta, int $maximo, string $disco = 'local'): array
    {
        $almacen = Storage::disk($disco);

        // Orden enviado (solo rutas que ya pertenecen al registro); las que no vinieron se conservan al final
        $orden = array_values(array_intersect($request->input('orden', []), $actuales));
        $orden = array_merge($orden, array_values(array_diff($actuales, $orden)));

        $quitar = array_intersect($request->input('quitar', []), $actuales);
        foreach ($quitar as $ruta) {
            $almacen->delete($ruta);
        }
        $fotos = array_values(array_diff($orden, $quitar));

        foreach ($request->file('fotos_nuevas', []) as $archivo) {
            if (count($fotos) >= $maximo) {
                break;
            }
            $fotos[] = $archivo->store($carpeta, $disco);
        }

        $portada = $request->input('portada');
        if ($portada && ($pos = array_search($portada, $fotos, true)) !== false) {
            array_splice($fotos, $pos, 1);
            array_unshift($fotos, $portada);
        }

        return $fotos;
    }

    /** Copia archivos a otra carpeta (para duplicar registros o crear una landing desde una ficha). */
    public static function copiar(array $rutas, string $carpetaDestino, string $disco = 'local'): array
    {
        $almacen = Storage::disk($disco);
        $copias = [];
        foreach ($rutas as $ruta) {
            if ($ruta && $almacen->exists($ruta)) {
                $destino = $carpetaDestino . '/' . basename($ruta);
                if ($destino !== $ruta) {
                    $almacen->copy($ruta, $destino);
                }
                $copias[] = $destino;
            }
        }

        return $copias;
    }
}
