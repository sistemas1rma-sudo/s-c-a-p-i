<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Prospecto registrado desde el formulario de una landing page. */
class LandingLead extends Model
{
    protected $fillable = [
        'landing_id', 'landing_slug', 'nombre', 'apellidos', 'telefono', 'email',
        'consentimiento', 'operacion', 'tipo_inmueble', 'origen_url', 'ip', 'user_agent',
    ];

    protected $casts = [
        'consentimiento' => 'boolean',
    ];

    public function landing()
    {
        return $this->belongsTo(Landing::class);
    }
}
