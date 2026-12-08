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
        $digitos = preg_replace('/\D/', '', (string) $this->telefono_contacto);

        return $digitos !== '' ? 'https://wa.me/52' . $digitos : null;
    }

    public function eliminarArchivos(): void
    {
        Storage::disk(self::DISCO)->deleteDirectory($this->carpeta());
    }
}
