<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * Ficha capturada directamente por Marketing (independiente de los expedientes).
 * Genera la Ficha Global y la Ficha Técnica con las plantillas corporativas.
 */
class FichaMarketing extends Model
{
    public const DISCO = 'local';

    public const OPERACIONES = ['Renta', 'Venta'];

    public const TIPOS = ['Departamento', 'Casa', 'Terreno', 'Local', 'Oficina', 'Bodega', 'Otro'];

    public const OPCIONES_SI_NO = ['Por confirmar', 'Sí', 'No'];

    protected $table = 'fichas_marketing';

    protected $guarded = ['id', 'user_id', 'fotos', 'foto_mapa'];

    protected $casts = [
        'precio' => 'decimal:2',
        'terreno_m2' => 'decimal:2',
        'construccion_m2' => 'decimal:2',
        'fotos' => 'array',
        'beneficios_ubicacion' => 'array',
    ];

    public function autor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function carpeta(): string
    {
        return 'fichas-marketing/FM-' . $this->id;
    }

    public function fotosOrdenadas(): array
    {
        return array_values($this->fotos ?? []);
    }

    /** URL estable de una foto (cambia si cambia el archivo, no si cambia el orden). */
    public function urlFoto(string $ruta): string
    {
        return route('marketing.propias.foto', [$this, basename($ruta)]);
    }

    public function urlMapa(): ?string
    {
        return $this->foto_mapa ? route('marketing.propias.mapa', [$this, 'v' => substr(md5($this->foto_mapa), 0, 8)]) : null;
    }

    public function portada(): ?string
    {
        return $this->fotosOrdenadas()[0] ?? null;
    }

    /** Líneas no vacías de un campo de texto multilínea (características, amenidades). */
    public function lineas(string $campo): array
    {
        return collect(preg_split('/\R/', (string) $this->{$campo}))
            ->map(fn ($l) => trim($l))
            ->filter()
            ->values()
            ->all();
    }

    /**
     * Dónde se usa cada fotografía según su posición (índice 0 = primera).
     * La Ficha Técnica no usa fotografías; solo la imagen de mapa.
     */
    public const USO_FOTOS = [
        0 => 'Portada · Ficha Global',
        1 => 'Ficha Global · recuadro FOTOS',
        2 => 'Ficha Global · recuadro VIDEO',
    ];

    public static function usoFoto(int $indice): ?string
    {
        return self::USO_FOTOS[$indice] ?? null;
    }

    /** Párrafos separados por línea en blanco (descripción de la Ficha Técnica). */
    public function parrafos(string $campo): array
    {
        return collect(preg_split('/\R\s*\R/', trim((string) $this->{$campo})))
            ->map(fn ($p) => trim(preg_replace('/\s*\R\s*/', ' ', $p)))
            ->filter()
            ->values()
            ->all();
    }

    /** Beneficios agrupados por categoría, en el orden en que se capturaron. */
    public function beneficiosAgrupados(): array
    {
        $grupos = [];
        foreach ($this->beneficios_ubicacion ?? [] as $b) {
            $categoria = trim((string) ($b['categoria'] ?? '')) ?: 'Otros puntos de interés';
            $grupos[$categoria][] = $b;
        }

        return $grupos;
    }

    /** Ícono (id de símbolo SVG) para una amenidad según palabras clave. */
    public static function iconoAmenidad(string $texto): string
    {
        $t = mb_strtolower($texto);
        $mapa = [
            'pool' => ['alberca', 'piscina'],
            'gym' => ['gym', 'gimnasio'],
            'shield' => ['acceso', 'vigilancia', 'seguridad', 'caseta'],
            'paw' => ['perro', 'mascota', 'pet'],
            'kids' => ['juegos', 'niños', 'infantil'],
            'ball' => ['cancha', 'básquet', 'basquet', 'fútbol', 'futbol', 'pádel', 'padel', 'tenis'],
            'tree' => ['jardín', 'jardin', 'parque', 'área verde', 'area verde', 'áreas verdes'],
            'grill' => ['asador', 'asadores', 'terraza', 'roof'],
            'people' => ['evento', 'salón', 'salon', 'casa club', 'club'],
        ];
        foreach ($mapa as $icono => $claves) {
            foreach ($claves as $clave) {
                if (str_contains($t, $clave)) {
                    return $icono;
                }
            }
        }

        return 'star';
    }

    public function tieneCaracteristica(string $texto): bool
    {
        return str_contains(mb_strtolower((string) $this->caracteristicas), mb_strtolower($texto));
    }

    public function precioFormateado(): string
    {
        return number_format((float) $this->precio, 2);
    }

    public function enlaceWhatsapp(): ?string
    {
        $digitos = preg_replace('/\D/', '', (string) config('rma.telefono_whatsapp'));

        return $digitos !== '' ? 'https://wa.me/52' . $digitos : null;
    }

    public function eliminarArchivos(): void
    {
        Storage::disk(self::DISCO)->deleteDirectory($this->carpeta());
    }
}
