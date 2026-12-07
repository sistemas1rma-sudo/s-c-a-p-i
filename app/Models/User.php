<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'rol',
        'telefono',
        'activo',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'activo' => 'boolean',
        ];
    }

    // Helpers de permisos (Gerencia tiene acceso total a todo)
    public function esGerencia(): bool
    {
        return $this->rol === 'gerencia';
    }

    public function puedeOperarExpedientes(): bool
    {
        return in_array($this->rol, ['asesor', 'titulacion', 'recepcion', 'gerencia']);
    }

    public function puedeAuditarExpedientes(): bool
    {
        return in_array($this->rol, ['titulacion', 'recepcion', 'gerencia']);
    }

    public function puedeOperarMarketing(): bool
    {
        return in_array($this->rol, ['marketing', 'gerencia']);
    }
}