<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expediente extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'fecha_escritura' => 'date',
        'tiene_gravamen' => 'boolean',
        'regimen_condominal' => 'boolean',
        'con_muebles' => 'boolean',
    ];

    public function asesor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function documentos()
    {
        return $this->hasMany(ExpedienteDocumento::class);
    }
}