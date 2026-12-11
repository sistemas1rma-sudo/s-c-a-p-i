<?php

namespace App\Http\Controllers;

use App\Models\FichaMarketing;
use App\Models\Landing;
use App\Models\LandingLead;
use App\Support\GestorFotos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Creador de landing pages de Marketing (antes "RMA Landing Studio" en Netlify + Supabase).
 * Las landings se publican en /p/{slug}; los prospectos se guardan en landing_leads.
 */
class LandingController extends Controller
{
    private const MAX_CARACTERISTICAS = 12;

    public function index(Request $request)
    {
        $this->autorizar();

        $buscar = trim((string) $request->query('q', ''));
        $landings = Landing::withCount('prospectos')
            ->when($buscar !== '', fn ($q) => $q->where(fn ($q) => $q
                ->where('nombre', 'like', "%{$buscar}%")
                ->orWhere('slug', 'like', "%{$buscar}%")
                ->orWhere('zona', 'like', "%{$buscar}%")))
            ->orderByDesc('updated_at')
            ->paginate(20)
            ->withQueryString();

        $fichas = FichaMarketing::orderByDesc('updated_at')->limit(100)->get(['id', 'nombre', 'zona']);

        return view('marketing.landings.index', compact('landings', 'buscar', 'fichas'));
    }

    public function create()
    {
        $this->autorizar();

        return view('marketing.landings.form', ['landing' => new Landing([
            'titulo' => 'Casa en renta',
            'ubicacion' => 'Querétaro',
            'whatsapp' => '52' . preg_replace('/\D/', '', config('rma.telefono_whatsapp')),
        ])]);
    }

    /** Crea una landing en borrador con los datos y fotos de una ficha propia. */
    public function desdeFicha(FichaMarketing $ficha)
    {
        $this->autorizar();

        $landing = new Landing(Landing::datosDesdeFicha($ficha));
        $landing->user_id = Auth::id();
        $landing->fotos = [];
        $landing->save();
        $landing->fotos = array_slice(GestorFotos::copiar($ficha->fotosOrdenadas(), $landing->carpeta(), Landing::DISCO), 0, Landing::MAX_FOTOS);
        $landing->save();

        return redirect()->route('marketing.landings.edit', $landing)
            ->with('success', 'Landing creada en borrador con los datos y ' . count($landing->fotos) . ' foto(s) de la ficha «' . $ficha->nombre . '». Revisa y publica.');
    }

    public function store(Request $request)
    {
        $this->autorizar();

        $data = $this->validar($request);
        $landing = new Landing($this->datosLanding($request, $data));
        $landing->user_id = Auth::id();
        $landing->fotos = [];
        $landing->save();

        $this->guardarArchivos($request, $landing);
        $this->aplicarPublicacion($request, $landing);

        return redirect()->route('marketing.landings.edit', $landing)->with('success', $this->mensajeGuardado($landing));
    }

    public function edit(Landing $landing)
    {
        $this->autorizar();

        return view('marketing.landings.form', compact('landing'));
    }

    public function update(Request $request, Landing $landing)
    {
        $this->autorizar();

        $data = $this->validar($request, $landing);
        $landing->fill($this->datosLanding($request, $data));
        $this->guardarArchivos($request, $landing);
        $this->aplicarPublicacion($request, $landing);

        return redirect()->route('marketing.landings.edit', $landing)->with('success', $this->mensajeGuardado($landing));
    }

    public function duplicar(Landing $landing)
    {
        $this->autorizar();

        $copia = $landing->replicate(['fotos', 'pdf_tecnica', 'pdf_global', 'publicada', 'publicada_en', 'slug']);
        $copia->slug = Landing::slugDisponible($landing->slug . '-copia');
        $copia->nombre = mb_substr($landing->nombre . ' (copia)', 0, 255);
        $copia->publicada = false;
        $copia->user_id = Auth::id();
        $copia->fotos = [];
        $copia->save();

        $copia->fotos = GestorFotos::copiar($landing->fotosOrdenadas(), $copia->carpeta(), Landing::DISCO);
        foreach (['pdf_tecnica', 'pdf_global'] as $campo) {
            $copia->{$campo} = GestorFotos::copiar(array_filter([$landing->{$campo}]), $copia->carpeta() . '/docs', Landing::DISCO)[0] ?? null;
        }
        $copia->save();

        return redirect()->route('marketing.landings.edit', $copia)
            ->with('success', 'Copia creada en borrador con la URL /p/' . $copia->slug . '. Ajusta los datos y publica.');
    }

    public function destroy(Landing $landing)
    {
        $this->autorizar();

        $landing->eliminarArchivos();
        $landing->delete();

        return redirect()->route('marketing.landings.index')
            ->with('success', 'Landing eliminada. Sus prospectos se conservan en el listado de prospectos.');
    }

    /** Vista previa de lo guardado (también de borradores); el formulario no registra prospectos. */
    public function vistaPrevia(Landing $landing)
    {
        $this->autorizar();

        return view('landings.publica', $this->datosVista($landing, 'vista_previa'));
    }

    /**
     * Descarga la landing como ZIP para subirla a Hostinger u otro hosting.
     * El formulario envía los prospectos a RMA360°, así que la landing queda publicada.
     */
    public function exportar(Landing $landing)
    {
        $this->autorizar();

        if (! class_exists(\ZipArchive::class)) {
            return back()->withErrors(['zip' => 'El servidor no tiene habilitada la extensión ZIP de PHP. En php.ini activa la línea "extension=zip" y reinicia el servidor.']);
        }
        if (! count($landing->fotosOrdenadas())) {
            return back()->withErrors(['fotos_nuevas' => 'Agrega al menos una foto antes de exportar la landing.']);
        }

        $landing->publicada = true;
        $landing->publicada_en ??= now();
        $landing->save();

        $disco = Storage::disk(Landing::DISCO);
        $archivos = [];
        $fotos = [];
        foreach ($landing->fotosOrdenadas() as $i => $ruta) {
            if ($disco->exists($ruta)) {
                $nombre = 'assets/foto-' . ($i + 1) . '.' . strtolower(pathinfo($ruta, PATHINFO_EXTENSION) ?: 'jpg');
                $archivos[$nombre] = $disco->path($ruta);
                $fotos[] = './' . $nombre;
            }
        }
        $docs = [];
        foreach (['pdf_tecnica' => 'ficha-tecnica.pdf', 'pdf_global' => 'ficha-global.pdf'] as $campo => $nombre) {
            if ($landing->{$campo} && $disco->exists($landing->{$campo})) {
                $archivos['assets/' . $nombre] = $disco->path($landing->{$campo});
                $docs[$campo] = './assets/' . $nombre;
            }
        }
        $archivos['assets/logo-rma.png'] = public_path(config('rma.logo_serif'));
        foreach (glob(public_path('fonts/rma/web/*.woff2')) as $fuente) {
            $archivos['assets/fonts/web/' . basename($fuente)] = $fuente;
        }

        $html = view('landings.publica', $this->datosVista($landing, 'exportar', [
            'fotos' => $fotos,
            'pdf_tecnica' => $docs['pdf_tecnica'] ?? null,
            'pdf_global' => $docs['pdf_global'] ?? null,
            'logo' => './assets/logo-rma.png',
            'fuentes' => './assets/fonts/rma-tipografia.css',
        ]))->render();

        $zipRuta = tempnam(sys_get_temp_dir(), 'landing') . '.zip';
        $zip = new \ZipArchive();
        $zip->open($zipRuta, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        $zip->addFromString('index.html', $html);
        $zip->addFromString('assets/fonts/rma-tipografia.css', file_get_contents(public_path('fonts/rma/rma-tipografia.css')));
        foreach ($archivos as $nombre => $ruta) {
            $zip->addFile($ruta, $nombre);
        }
        $zip->addFromString('LEEME.txt', implode("\r\n", [
            'Landing: ' . $landing->nombre,
            '',
            '1. Sube y descomprime todos los archivos en la carpeta web de Hostinger (public_html o una subcarpeta).',
            '2. Abre index.html mediante HTTPS y prueba el formulario.',
            '3. Los prospectos se guardan en RMA360° (' . url('/') . '), en Marketing > Prospectos de landings.',
            '   La landing debe seguir PUBLICADA en RMA360° para que el formulario funcione.',
            '4. Si cambias la landing en RMA360°, vuelve a descargar el ZIP y reemplaza los archivos.',
            '',
            'YouTube, Google Maps y el píxel de Meta requieren conexión a internet.',
        ]));
        $zip->close();

        return response()->download($zipRuta, 'rma-' . $landing->slug . '.zip')->deleteFileAfterSend();
    }

    public function prospectos(Request $request)
    {
        $this->autorizar();

        $consulta = $this->consultaProspectos($request);

        return view('marketing.landings.prospectos', [
            'prospectos' => $consulta->paginate(50)->withQueryString(),
            'landings' => Landing::orderBy('nombre')->get(['id', 'nombre', 'slug']),
            'filtro' => $request->query('landing'),
        ]);
    }

    public function prospectosCsv(Request $request)
    {
        $this->autorizar();

        $filas = $this->consultaProspectos($request)->limit(5000)->get();
        // Evita que Excel interprete celdas como fórmulas (=, +, -, @)
        $celda = fn ($v) => '"' . str_replace('"', '""', preg_replace('/^[=+\-@]/', "'$0", (string) $v)) . '"';

        $csv = "\xEF\xBB\xBF" . implode(',', ['Fecha', 'Landing', 'Nombre', 'Apellidos', 'Teléfono', 'Correo', 'Consentimiento']) . "\r\n";
        foreach ($filas as $p) {
            $csv .= implode(',', array_map($celda, [
                $p->created_at?->format('Y-m-d H:i'),
                $p->landing?->nombre ?? $p->landing_slug,
                $p->nombre, $p->apellidos, $p->telefono, $p->email,
                $p->consentimiento ? 'Sí' : 'No',
            ])) . "\r\n";
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="prospectos-rma-' . now()->format('Ymd-His') . '.csv"',
        ]);
    }

    // ------------------------------------------------------------------

    private function autorizar(): void
    {
        abort_unless(Auth::user()?->puedeOperarMarketing(), 403);
    }

    private function consultaProspectos(Request $request)
    {
        return LandingLead::with('landing:id,nombre,slug')
            ->whereNotNull('landing_slug')
            ->when($request->query('landing'), fn ($q, $id) => $q->where('landing_id', $id))
            ->orderByDesc('created_at');
    }

    /** Datos para la vista pública (publicada, vista previa o exportada a ZIP). */
    public static function datosVista(Landing $landing, string $modo, array $recursos = []): array
    {
        return [
            'landing' => $landing,
            'modo' => $modo,
            'fotos' => $recursos['fotos'] ?? array_map(fn ($r) => $landing->urlArchivo($r), $landing->fotosOrdenadas()),
            'pdfTecnica' => array_key_exists('pdf_tecnica', $recursos) ? $recursos['pdf_tecnica'] : $landing->urlArchivo($landing->pdf_tecnica),
            'pdfGlobal' => array_key_exists('pdf_global', $recursos) ? $recursos['pdf_global'] : $landing->urlArchivo($landing->pdf_global),
            'logo' => $recursos['logo'] ?? asset(config('rma.logo_serif')),
            'fuentes' => $recursos['fuentes'] ?? asset('fonts/rma/rma-tipografia.css'),
            'apiProspectos' => route('landings.prospecto', $landing->slug),
        ];
    }

    private function validar(Request $request, ?Landing $landing = null): array
    {
        $request->merge([
            'slug' => mb_strtolower(trim((string) $request->input('slug'))),
            'whatsapp' => preg_replace('/\D/', '', (string) $request->input('whatsapp')),
        ]);

        $actuales = $landing?->fotosOrdenadas() ?? [];
        $sinHeic = function (string $atributo, $archivo, \Closure $falla) {
            if ($archivo instanceof \Illuminate\Http\UploadedFile && $archivo->isValid()
                && preg_match('#^image/hei[cf]#i', (string) $archivo->getMimeType())) {
                $falla('La foto «' . $archivo->getClientOriginalName() . '» es HEIC (iPhone) y no se alcanzó a convertir. Vuelve a elegirla y espera a que diga «HEIC → JPG» antes de guardar.');
            }
        };

        $data = $request->validate(array_merge([
            'accion' => ['required', Rule::in(['publicar', 'borrador'])],
            'nombre' => 'required|string|max:255',
            'slug' => ['required', 'regex:/^[a-z0-9][a-z0-9-]{0,79}$/', Rule::unique('landings', 'slug')->ignore($landing?->id)],
            'titulo' => 'required|string|max:120',
            'modelo' => 'nullable|string|max:120',
            'ubicacion' => 'required|string|max:255',
            'zona' => 'nullable|string|max:120',
            'renta' => 'nullable|numeric|min:0|max:999999999999',
            'venta' => 'nullable|numeric|min:0|max:999999999999',
            'nota_precio' => 'nullable|string|max:120',
            'descripcion' => 'required|string|max:5000',
            'car_valor' => 'nullable|array|max:' . self::MAX_CARACTERISTICAS,
            'car_valor.*' => 'nullable|string|max:40',
            'car_etiqueta' => 'nullable|array|max:' . self::MAX_CARACTERISTICAS,
            'car_etiqueta.*' => 'nullable|string|max:40',
            'amenidades_lista' => 'nullable|array|max:30',
            'amenidades_lista.*' => 'nullable|string|max:120',
            'video' => ['nullable', 'string', 'max:255', function ($a, $v, $falla) {
                if (trim((string) $v) !== '' && ! Landing::idYoutube($v)) {
                    $falla('El video debe ser un enlace de YouTube válido o su ID de 11 caracteres.');
                }
            }],
            'whatsapp' => ['required', 'regex:/^[0-9]{10,15}$/'],
            'mapa_url' => 'nullable|url:https|max:500',
            'pixel' => ['nullable', 'regex:/^[0-9]{8,25}$/'],
            'fotos_nuevas.*' => ['bail', $sinHeic, 'image', 'mimes:jpeg,jpg,png,webp', 'max:10240'],
            'pdf_tecnica' => 'nullable|file|mimes:pdf|max:20480',
            'pdf_global' => 'nullable|file|mimes:pdf|max:20480',
            'quitar_pdf_tecnica' => 'nullable|boolean',
            'quitar_pdf_global' => 'nullable|boolean',
        ], GestorFotos::reglas($actuales, Landing::MAX_FOTOS)), [
            'slug.regex' => 'La URL solo puede llevar minúsculas, números y guiones (p. ej. zibata-iolita).',
            'slug.unique' => 'Ya existe una landing con esa URL. Elige otra.',
            'whatsapp.regex' => 'El WhatsApp debe tener de 10 a 15 dígitos (con código de país, p. ej. 524421234567).',
            'mapa_url.url' => 'El enlace de Google Maps debe empezar con https://',
            'pixel.regex' => 'El ID del píxel de Meta son solo números (8 a 25 dígitos).',
            'fotos_nuevas.*.uploaded' => 'La fotografía nueva #:position no se pudo subir: pesa más de lo que permite el servidor (' . ini_get('upload_max_filesize') . ').',
            'pdf_tecnica.uploaded' => 'El PDF de la ficha técnica pesa más de lo que permite el servidor (' . ini_get('upload_max_filesize') . ').',
            'pdf_global.uploaded' => 'El PDF de la ficha global pesa más de lo que permite el servidor (' . ini_get('upload_max_filesize') . ').',
        ]);

        // Para publicar se necesita al menos una foto
        if ($data['accion'] === 'publicar') {
            $quedan = count(array_diff($actuales, $request->input('quitar', []))) + count($request->file('fotos_nuevas', []));
            if ($quedan === 0) {
                throw ValidationException::withMessages(['fotos_nuevas' => 'Agrega al menos una foto para publicar la landing (puedes guardarla como borrador mientras tanto).']);
            }
        }

        return $data;
    }

    private function datosLanding(Request $request, array $data): array
    {
        $caracteristicas = [];
        $etiquetas = $request->input('car_etiqueta', []);
        foreach ($request->input('car_valor', []) as $i => $valor) {
            $valor = trim((string) $valor);
            $etiqueta = trim((string) ($etiquetas[$i] ?? ''));
            if ($valor !== '' || $etiqueta !== '') {
                $caracteristicas[] = [$valor, $etiqueta];
            }
        }

        return [
            'nombre' => $data['nombre'],
            'slug' => $data['slug'],
            'titulo' => $data['titulo'],
            'modelo' => $data['modelo'] ?? null,
            'ubicacion' => $data['ubicacion'],
            'zona' => $data['zona'] ?? null,
            'renta' => ($data['renta'] ?? null) ?: null,
            'venta' => ($data['venta'] ?? null) ?: null,
            'nota_precio' => $data['nota_precio'] ?? null,
            'descripcion' => $data['descripcion'],
            'caracteristicas' => $caracteristicas,
            'amenidades' => collect($request->input('amenidades_lista', []))->map(fn ($v) => trim((string) $v))->filter()
                ->unique(fn ($v) => mb_strtolower($v))->values()->all(),
            'video' => Landing::idYoutube($data['video'] ?? null),
            'whatsapp' => $data['whatsapp'],
            'mapa_url' => $data['mapa_url'] ?? null,
            'pixel' => $data['pixel'] ?? null,
        ];
    }

    private function guardarArchivos(Request $request, Landing $landing): void
    {
        $disco = Storage::disk(Landing::DISCO);
        $landing->fotos = GestorFotos::aplicar($request, $landing->fotosOrdenadas(), $landing->carpeta(), Landing::MAX_FOTOS, Landing::DISCO);

        foreach (['pdf_tecnica', 'pdf_global'] as $campo) {
            if (($request->boolean('quitar_' . $campo) || $request->hasFile($campo)) && $landing->{$campo}) {
                $disco->delete($landing->{$campo});
                $landing->{$campo} = null;
            }
            if ($request->hasFile($campo)) {
                $landing->{$campo} = $request->file($campo)->store($landing->carpeta() . '/docs', Landing::DISCO);
            }
        }
        $landing->save();
    }

    private function aplicarPublicacion(Request $request, Landing $landing): void
    {
        $publicar = $request->input('accion') === 'publicar';
        $landing->publicada = $publicar;
        if ($publicar) {
            $landing->publicada_en ??= now();
        }
        $landing->save();
    }

    private function mensajeGuardado(Landing $landing): string
    {
        return $landing->publicada
            ? 'Landing publicada en ' . $landing->urlPublica()
            : 'Borrador guardado. No es visible públicamente hasta que la publiques.';
    }
}
