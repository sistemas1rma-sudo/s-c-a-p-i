<?php

namespace App\Http\Controllers;

use App\Models\FichaMarketing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/**
 * Fichas Globales / Técnicas capturadas por Marketing mediante formulario propio.
 * Se guardan en `fichas_marketing`, totalmente aparte de los expedientes.
 */
class FichaMarketingController extends Controller
{
    private const MAX_FOTOS = 30;

    private const FILAS_BENEFICIOS = 25;

    /** Texto de relleno del molde, p. ej. [ZONA] o [MONTO]. */
    private const MARCA_MOLDE = '/\[[A-ZÁÉÍÓÚÑ ]{3,}\]/u';

    public function index(Request $request)
    {
        $this->autorizar();

        $buscar = trim((string) $request->query('q', ''));

        $fichas = FichaMarketing::with('autor')
            ->when($buscar !== '', fn ($q) => $q->where(function ($q) use ($buscar) {
                $q->where('nombre', 'like', "%{$buscar}%")
                    ->orWhere('zona', 'like', "%{$buscar}%")
                    ->orWhere('domicilio', 'like', "%{$buscar}%");
            }))
            ->orderByDesc('updated_at')
            ->paginate(20)
            ->withQueryString();

        return view('marketing.propias.index', compact('fichas', 'buscar'));
    }

    public function create(Request $request)
    {
        $this->autorizar();

        $molde = $request->boolean('molde') ? config('rma.molde', []) : [];
        $beneficios = $molde['beneficios_ubicacion'] ?? [];
        unset($molde['beneficios_ubicacion']);

        return view('marketing.propias.form', [
            'ficha' => new FichaMarketing(array_merge([
                'operacion' => 'Renta',
                'tipo_inmueble' => 'Departamento',
            ], $molde)),
            'beneficios' => $this->filasBeneficios($beneficios),
            'desdeMolde' => (bool) $molde,
        ]);
    }

    public function store(Request $request)
    {
        $this->autorizar();

        $data = $this->validar($request);

        $ficha = new FichaMarketing($this->datosFicha($request, $data));
        $ficha->user_id = Auth::id();
        $ficha->fotos = [];
        $ficha->save();

        $this->guardarMultimedia($request, $ficha);

        return redirect()->route('marketing.propias.edit', $ficha)
            ->with('success', 'Ficha creada. Ya puedes generar la Ficha Global y la Ficha Técnica.');
    }

    public function edit(FichaMarketing $ficha)
    {
        $this->autorizar();

        return view('marketing.propias.form', [
            'ficha' => $ficha,
            'beneficios' => $this->filasBeneficios($ficha->beneficios_ubicacion ?? []),
        ]);
    }

    public function update(Request $request, FichaMarketing $ficha)
    {
        $this->autorizar();

        $data = $this->validar($request, $ficha);

        $ficha->fill($this->datosFicha($request, $data));
        $this->guardarMultimedia($request, $ficha);

        return redirect()->route('marketing.propias.edit', $ficha)
            ->with('success', 'Ficha actualizada.');
    }

    public function duplicar(FichaMarketing $ficha)
    {
        $this->autorizar();

        $copia = $ficha->replicate(['fotos', 'foto_mapa']);
        $copia->nombre = mb_substr($ficha->nombre . ' (copia)', 0, 255);
        $copia->user_id = Auth::id();
        $copia->fotos = [];
        $copia->foto_mapa = null;
        $copia->save();

        // Copiar archivos a la carpeta de la nueva ficha
        $disco = Storage::disk(FichaMarketing::DISCO);
        $fotos = [];
        foreach ($ficha->fotosOrdenadas() as $ruta) {
            if ($disco->exists($ruta)) {
                $destino = $copia->carpeta() . '/' . basename($ruta);
                $disco->copy($ruta, $destino);
                $fotos[] = $destino;
            }
        }
        $copia->fotos = $fotos;

        if ($ficha->foto_mapa && $disco->exists($ficha->foto_mapa)) {
            $destino = $copia->carpeta() . '/mapa/' . basename($ficha->foto_mapa);
            $disco->copy($ficha->foto_mapa, $destino);
            $copia->foto_mapa = $destino;
        }
        $copia->save();

        return redirect()->route('marketing.propias.edit', $copia)
            ->with('success', 'Ficha duplicada. Ajusta los datos de la nueva propiedad.');
    }

    public function destroy(FichaMarketing $ficha)
    {
        $this->autorizar();

        $ficha->eliminarArchivos();
        $ficha->delete();

        return redirect()->route('marketing.propias.index')
            ->with('success', 'Ficha eliminada junto con sus fotografías.');
    }

    /** Vista de impresión (Guardar como PDF desde el navegador) con las plantillas corporativas. */
    public function imprimir(FichaMarketing $ficha, string $tipo)
    {
        $this->autorizar();
        abort_unless(in_array($tipo, ['global', 'tecnica'], true), 404);

        return view($tipo === 'global' ? 'marketing.propias.ficha_global' : 'marketing.propias.ficha_tecnica', [
            'ficha' => $ficha,
            'tipo' => $tipo,
            'fotos' => array_map(fn ($ruta) => $ficha->urlFoto($ruta), $ficha->fotosOrdenadas()),
            'mapa' => $ficha->urlMapa(),
        ]);
    }

    /** Sirve una foto por su nombre de archivo (único), así el navegador nunca muestra una foto vieja. */
    public function foto(FichaMarketing $ficha, string $archivo)
    {
        $this->autorizar();

        $ruta = collect($ficha->fotosOrdenadas())->first(fn ($r) => basename($r) === $archivo);

        return $this->servirImagen($ruta);
    }

    public function mapa(FichaMarketing $ficha)
    {
        $this->autorizar();

        return $this->servirImagen($ficha->foto_mapa);
    }

    // ------------------------------------------------------------------

    private function autorizar(): void
    {
        abort_unless(Auth::user()?->puedeOperarMarketing(), 403);
    }

    private function servirImagen(?string $ruta)
    {
        $disco = Storage::disk(FichaMarketing::DISCO);
        abort_unless($ruta && $disco->exists($ruta), 404);

        return response()->file($disco->path($ruta), [
            'Cache-Control' => 'private, max-age=86400',
        ]);
    }

    private function validar(Request $request, ?FichaMarketing $ficha = null): array
    {
        $siNo = Rule::in(FichaMarketing::OPCIONES_SI_NO);

        // Las HEIC se convierten a JPG en el navegador; si alguna llega sin convertir se explica cuál
        $sinHeic = function (string $atributo, $archivo, \Closure $falla) {
            if ($archivo instanceof \Illuminate\Http\UploadedFile && $archivo->isValid()
                && preg_match('#^image/hei[cf]#i', (string) $archivo->getMimeType())) {
                $falla('La foto «' . $archivo->getClientOriginalName() . '» es HEIC (iPhone) y no se alcanzó a convertir. Vuelve a elegirla y espera a que en la vista previa diga «HEIC → JPG» antes de guardar.');
            }
        };

        return $request->validate([
            'nombre' => 'required|string|max:255',
            'operacion' => ['required', Rule::in(FichaMarketing::OPERACIONES)],
            'tipo_inmueble' => ['required', Rule::in(FichaMarketing::TIPOS)],
            'precio' => 'required|numeric|gt:0|max:999999999999',
            'zona' => 'nullable|string|max:255',
            'domicilio' => 'nullable|string|max:255',
            'url_google_maps' => 'nullable|url:http,https|max:500',
            'incluye_mantenimiento' => ['required', $siNo],
            'costo_mantenimiento' => ['nullable', 'string', 'max:60', 'not_regex:' . self::MARCA_MOLDE],
            'telefono_contacto' => 'nullable|string|max:30',
            'url_video' => 'nullable|url:http,https|max:500',
            'url_fotos' => 'nullable|url:http,https|max:500',
            'url_descripcion' => 'nullable|url:http,https|max:500',

            'recamaras' => 'nullable|integer|min:0|max:999',
            'banos' => 'nullable|numeric|min:0|max:999',
            'estacionamientos' => 'nullable|integer|min:0|max:999',
            'plantas' => 'nullable|integer|min:0|max:999',
            'terreno_m2' => 'nullable|numeric|min:0|max:99999999',
            'construccion_m2' => 'nullable|numeric|min:0|max:99999999',
            'prototipo' => 'nullable|string|max:255',
            'materiales' => 'nullable|string|max:255',
            'condominio' => ['required', $siNo],
            'amueblado' => ['required', $siNo],
            'acepta_mascotas' => 'nullable|string|max:255',
            'acepta_ninos' => 'nullable|string|max:255',
            'perfil_profesional' => 'nullable|string|max:255',
            'cupo_maximo' => 'nullable|integer|min:0|max:999',
            'descripcion' => ['nullable', 'string', 'max:5000', 'not_regex:' . self::MARCA_MOLDE],
            'caracteristicas' => 'nullable|string|max:5000',
            'amenidades' => 'nullable|string|max:5000',
            'caracteristicas_lista' => 'nullable|array|max:40',
            'caracteristicas_lista.*' => 'nullable|string|max:120',
            'amenidades_lista' => 'nullable|array|max:40',
            'amenidades_lista.*' => 'nullable|string|max:120',

            'uso_inmueble' => 'nullable|string|max:255',
            'vigencia_minima' => 'nullable|string|max:255',
            'aval_sin_poliza' => ['required', $siNo],
            'penalizacion_anticipada' => 'nullable|string|max:255',
            'forma_pago' => 'nullable|string|max:255',
            'plazo_gracia' => 'nullable|string|max:255',
            'poliza_juridica' => 'nullable|string|max:255',
            'facturacion' => ['required', $siNo],
            'internet' => 'nullable|string|max:255',
            'agua' => 'nullable|string|max:255',
            'gas' => 'nullable|string|max:255',

            'ben_lugar' => 'nullable|array|max:' . self::FILAS_BENEFICIOS,
            'ben_lugar.*' => 'nullable|string|max:255',
            'ben_km' => 'nullable|array|max:' . self::FILAS_BENEFICIOS,
            'ben_km.*' => 'nullable|string|max:40',
            'ben_tiempo' => 'nullable|array|max:' . self::FILAS_BENEFICIOS,
            'ben_tiempo.*' => 'nullable|string|max:40',
            'ben_categoria' => 'nullable|array|max:' . self::FILAS_BENEFICIOS,
            'ben_categoria.*' => 'nullable|string|max:80',

            'fotos_nuevas' => 'nullable|array|max:' . self::MAX_FOTOS,
            'fotos_nuevas.*' => ['bail', $sinHeic, 'image', 'mimes:jpeg,jpg,png,webp', 'max:10240'],
            'orden' => 'nullable|array',
            'orden.*' => ['string', Rule::in($ficha?->fotosOrdenadas() ?? [])],
            'quitar' => 'nullable|array',
            'quitar.*' => ['string', Rule::in($ficha?->fotosOrdenadas() ?? [])],
            'portada' => 'nullable|string',
            'foto_mapa' => ['nullable', 'bail', $sinHeic, 'image', 'mimes:jpeg,jpg,png,webp', 'max:10240'],
            'quitar_mapa' => 'nullable|boolean',
        ], [
            'precio.gt' => 'Ingresa un precio mayor a cero.',
            'not_regex' => 'El campo :attribute todavía tiene texto del molde entre [CORCHETES]; reemplázalo con el dato real.',
            'fotos_nuevas.*.image' => 'La fotografía nueva #:position no es una imagen admitida (JPG, PNG o WEBP). Las fotos HEIC de iPhone se convierten solas en el navegador: si llegó una sin convertir, actualiza Chrome o Edge e intenta de nuevo.',
            'fotos_nuevas.*.mimes' => 'La fotografía nueva #:position debe ser JPG, PNG o WEBP (las HEIC se convierten solas en el navegador).',
            'foto_mapa.image' => 'La imagen del mapa debe ser JPG, PNG o WEBP (las HEIC se convierten solas en el navegador).',
            'foto_mapa.mimes' => 'La imagen del mapa debe ser JPG, PNG o WEBP (las HEIC se convierten solas en el navegador).',
            'fotos_nuevas.*.max' => 'Cada fotografía debe pesar máximo 10 MB.',
            'fotos_nuevas.*.uploaded' => 'La fotografía nueva #:position no se pudo subir: pesa más de lo que permite el servidor (' . ini_get('upload_max_filesize') . ' por archivo).',
            'foto_mapa.uploaded' => 'La imagen del mapa no se pudo subir: pesa más de lo que permite el servidor (' . ini_get('upload_max_filesize') . ').',
        ]);
    }

    /** Campos de texto/número de la ficha + tabla de beneficios normalizada. */
    private function datosFicha(Request $request, array $data): array
    {
        $campos = collect($data)->except([
            'caracteristicas_lista', 'amenidades_lista',
            'ben_lugar', 'ben_km', 'ben_tiempo', 'ben_categoria', 'fotos_nuevas', 'orden', 'quitar',
            'portada', 'foto_mapa', 'quitar_mapa',
        ])->all();

        $beneficios = [];
        $kms = $request->input('ben_km', []);
        $tiempos = $request->input('ben_tiempo', []);
        $categorias = $request->input('ben_categoria', []);
        foreach ($request->input('ben_lugar', []) as $i => $lugar) {
            $lugar = trim((string) $lugar);
            if ($lugar !== '') {
                $beneficios[] = [
                    'categoria' => trim((string) ($categorias[$i] ?? '')),
                    'lugar' => $lugar,
                    'km' => trim((string) ($kms[$i] ?? '')),
                    'tiempo' => trim((string) ($tiempos[$i] ?? '')),
                ];
            }
        }
        $campos['beneficios_ubicacion'] = $beneficios;

        // Características y amenidades llegan como lista de opciones; se guardan una por línea
        foreach (['caracteristicas', 'amenidades'] as $campo) {
            if ($request->has($campo . '_lista')) {
                $campos[$campo] = collect($request->input($campo . '_lista', []))
                    ->map(fn ($v) => trim((string) $v))
                    ->filter()
                    ->unique(fn ($v) => mb_strtolower($v))
                    ->implode("\n");
            }
        }

        return $campos;
    }

    /** Ordena, quita y agrega fotografías; reemplaza o quita el mapa. Guarda la ficha. */
    private function guardarMultimedia(Request $request, FichaMarketing $ficha): void
    {
        $disco = Storage::disk(FichaMarketing::DISCO);
        $actuales = $ficha->fotosOrdenadas();

        // Orden enviado desde el formulario (solo rutas que ya pertenecen a esta ficha)
        $orden = array_values(array_intersect($request->input('orden', []), $actuales));
        // Las fotos que no vinieron en el orden se conservan al final
        $orden = array_merge($orden, array_values(array_diff($actuales, $orden)));

        $quitar = array_intersect($request->input('quitar', []), $actuales);
        foreach ($quitar as $ruta) {
            $disco->delete($ruta);
        }
        $fotos = array_values(array_diff($orden, $quitar));

        foreach ($request->file('fotos_nuevas', []) as $archivo) {
            if (count($fotos) >= self::MAX_FOTOS) {
                break;
            }
            $fotos[] = $archivo->store($ficha->carpeta(), FichaMarketing::DISCO);
        }

        $portada = $request->input('portada');
        if ($portada && ($pos = array_search($portada, $fotos, true)) !== false) {
            array_splice($fotos, $pos, 1);
            array_unshift($fotos, $portada);
        }

        $ficha->fotos = $fotos;

        if ($request->boolean('quitar_mapa') && $ficha->foto_mapa) {
            $disco->delete($ficha->foto_mapa);
            $ficha->foto_mapa = null;
        }
        if ($request->hasFile('foto_mapa')) {
            if ($ficha->foto_mapa) {
                $disco->delete($ficha->foto_mapa);
            }
            $ficha->foto_mapa = $request->file('foto_mapa')->store($ficha->carpeta() . '/mapa', FichaMarketing::DISCO);
        }

        $ficha->save();
    }

    private function filasBeneficios(array $beneficios): array
    {
        $filas = array_values($beneficios);
        while (count($filas) < self::FILAS_BENEFICIOS) {
            $filas[] = ['categoria' => '', 'lugar' => '', 'km' => '', 'tiempo' => ''];
        }

        return array_slice($filas, 0, self::FILAS_BENEFICIOS);
    }
}
