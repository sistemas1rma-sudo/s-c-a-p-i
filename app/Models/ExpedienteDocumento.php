<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExpedienteDocumento extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'fecha_revision' => 'datetime',
    ];

    public function expediente()
    {
        return $this->belongsTo(Expediente::class);
    }

    public function revisor()
    {
        return $this->belongsTo(User::class, 'revisado_por');
    }
}
