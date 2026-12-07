<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expediente extends Model
{
    public const ESTATUS_EN_INTEGRACION = 'EN_INTEGRACION';
    public const ESTATUS_EN_REVISION = 'EN_REVISION_ADMIN';
    public const ESTATUS_CON_OBSERVACIONES = 'CON_OBSERVACIONES';
    public const ESTATUS_VALIDADO = 'VALIDADO_PARA_CONTRATO';
    public const ESTATUS_CONTRATO_GENERADO = 'CONTRATO_GENERADO';
    public const ESTATUS_CERRADO = 'CERRADO';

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

    /**
     * Indica si el usuario puede ver / operar este expediente.
     * Los asesores solo ven los suyos; administración y gerencia ven todos.
     */
    public function esVisiblePara(User $user): bool
    {
        if ($user->puedeAuditarExpedientes()) {
            return true;
        }

        return $user->rol === 'asesor' && (int) $this->user_id === (int) $user->id;
    }

    /**
     * Recalcula el porcentaje de avance documental (documentos cargados / total).
     */
    public function recalcularAvance(): void
    {
        $total = $this->documentos()->count();
        $cargados = $this->documentos()->whereNotNull('ruta_archivo')->count();

        $this->porcentaje_avance = $total > 0 ? (int) round($cargados / $total * 100) : 0;
        $this->save();
    }

    /**
     * Ajusta el estatus del expediente según el dictamen de sus documentos.
     */
    public function recalcularEstatusPorDictamen(): void
    {
        $docs = $this->documentos()->get();

        if ($docs->contains('estatus', 'rechazado')) {
            $this->estatus = self::ESTATUS_CON_OBSERVACIONES;
        } elseif ($docs->isNotEmpty() && $docs->every(fn ($d) => $d->estatus === 'aprobado')) {
            $this->estatus = self::ESTATUS_VALIDADO;
        }

        $this->save();
    }
}
