<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Landing page de una propiedad, publicada en /p/{slug}.
 * Archivos (fotos y PDFs) en el disco privado; se sirven por ruta solo si está publicada
 * o si quien la ve es de Marketing.
 */
class Landing extends Model
{
    public const DISCO = 'local';

    public const MAX_FOTOS = 30;

    /** Dónde se usa cada foto según su posición. */
    public const USO_FOTOS = [
        0 => 'Portada del carrusel',
    ];

    protected $guarded = ['id', 'user_id', 'fotos', 'pdf_tecnica', 'pdf_global', 'publicada', 'publicada_en'];

    protected $casts = [
        'publicada' => 'boolean',
        'publicada_en' => 'datetime',
        'renta' => 'decimal:2',
        'venta' => 'decimal:2',
        'caracteristicas' => 'array',
        'amenidades' => 'array',
        'fotos' => 'array',
    ];

    public function getRouteKeyName(): string
    {
        return 'id';
    }

    public function autor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function ficha()
    {
        return $this->belongsTo(FichaMarketing::class, 'ficha_marketing_id');
    }

    public function prospectos()
    {
        return $this->hasMany(LandingLead::class);
    }

    public function carpeta(): string
    {
        return 'landings/L-' . $this->id;
    }

    public function fotosOrdenadas(): array
    {
        return array_values($this->fotos ?? []);
    }

    /** URL pública estable de un archivo de la landing (foto o PDF). */
    public function urlArchivo(?string $ruta): ?string
    {
        return $ruta ? route('landings.media', [$this->slug, basename($ruta)]) : null;
    }

    public function urlPublica(): string
    {
        return route('landings.publica', $this->slug);
    }

    /** Busca un archivo propio de la landing por su nombre (fotos y PDFs). */
    public function rutaDeArchivo(string $archivo): ?string
    {
        return collect([...$this->fotosOrdenadas(), $this->pdf_tecnica, $this->pdf_global])
            ->filter()
            ->first(fn ($r) => basename($r) === $archivo);
    }

    public function precioPrincipal(): ?float
    {
        return $this->renta ? (float) $this->renta : ($this->venta ? (float) $this->venta : null);
    }

    public function esRenta(): bool
    {
        return (bool) $this->renta;
    }

    public function eliminarArchivos(): void
    {
        Storage::disk(self::DISCO)->deleteDirectory($this->carpeta());
    }

    /** Extrae el ID de 11 caracteres de un enlace de YouTube (watch, youtu.be, shorts) o del ID directo. */
    public static function idYoutube(?string $valor): ?string
    {
        $valor = trim((string) $valor);
        if ($valor === '') {
            return null;
        }
        if (preg_match('/^[\w-]{11}$/', $valor)) {
            return $valor;
        }
        if (preg_match('#(?:v=|youtu\.be/|shorts/|embed/|live/)([\w-]{11})#', $valor, $m)) {
            return $m[1];
        }

        return null;
    }

    /** Sugiere un identificador de URL a partir del nombre, sin repetir uno existente. */
    public static function slugDisponible(string $base, ?int $excepto = null): string
    {
        $base = Str::limit(Str::slug($base) ?: 'propiedad', 70, '');
        $slug = $base;
        $n = 2;
        while (static::where('slug', $slug)->when($excepto, fn ($q) => $q->where('id', '!=', $excepto))->exists()) {
            $slug = $base . '-' . $n++;
        }

        return $slug;
    }

    /** Datos de una landing nueva a partir de una ficha propia de Marketing. */
    public static function datosDesdeFicha(FichaMarketing $f): array
    {
        $num = fn ($n) => $n === null || $n === '' ? null : rtrim(rtrim(number_format((float) $n, 2, '.', ','), '0'), '.');
        $esVenta = mb_strtolower($f->operacion) === 'venta';

        $caracteristicas = array_values(array_filter([
            $f->terreno_m2 ? [$num($f->terreno_m2) . ' m²', 'Terreno'] : null,
            $f->construccion_m2 ? [$num($f->construccion_m2) . ' m²', 'Construcción'] : null,
            $f->recamaras ? [(string) $f->recamaras, 'Habitaciones'] : null,
            ($f->banos !== null && $f->banos !== '') ? [$num($f->banos), 'Baños'] : null,
            $f->estacionamientos ? [(string) $f->estacionamientos, 'Estacionamientos'] : null,
            $f->plantas ? [(string) $f->plantas, 'Plantas'] : null,
        ]));
        foreach (array_slice($f->lineas('caracteristicas'), 0, 4) as $linea) {
            $caracteristicas[] = [$linea, 'Característica'];
        }

        $descripcion = implode("\n\n", $f->parrafos('descripcion')) ?: implode('. ', $f->lineas('caracteristicas'));
        $whatsapp = preg_replace('/\D/', '', (string) ($f->telefono_contacto ?: config('rma.telefono_contacto')));
        if (strlen($whatsapp) === 10) {
            $whatsapp = '52' . $whatsapp;
        }

        return [
            'ficha_marketing_id' => $f->id,
            'nombre' => $f->nombre,
            'slug' => static::slugDisponible($f->nombre),
            'titulo' => $f->tipo_inmueble . ' en ' . mb_strtolower($f->operacion),
            'modelo' => $f->prototipo,
            'ubicacion' => trim(($f->zona ? $f->zona . ', ' : '') . 'Querétaro'),
            'zona' => $f->zona,
            'renta' => $esVenta ? null : $f->precio,
            'venta' => $esVenta ? $f->precio : null,
            'nota_precio' => $f->incluye_mantenimiento === 'Sí' ? 'Incluye mantenimiento' : null,
            'descripcion' => $descripcion,
            'caracteristicas' => $caracteristicas,
            'amenidades' => $f->lineas('amenidades'),
            'video' => static::idYoutube($f->url_video),
            'whatsapp' => $whatsapp,
            'mapa_url' => $f->url_google_maps,
        ];
    }
}
