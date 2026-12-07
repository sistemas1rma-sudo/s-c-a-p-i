<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Métricas generales para el tablero según rol
        $expedientesQuery = DB::table('expedientes');
        if ($user->rol === 'asesor') {
            $expedientesQuery->where('user_id', $user->id);
        }

        $stats = [
            'total_expedientes' => (clone $expedientesQuery)->count(),
            'en_integracion'    => (clone $expedientesQuery)->where('estatus', 'EN_INTEGRACION')->count(),
            'en_revision'       => (clone $expedientesQuery)->where('estatus', 'EN_REVISION_ADMIN')->count(),
            'con_observaciones' => (clone $expedientesQuery)->where('estatus', 'CON_OBSERVACIONES')->count(),
            'listos_contrato'   => (clone $expedientesQuery)->whereIn('estatus', ['VALIDADO_PARA_CONTRATO', 'CONTRATO_GENERADO'])->count(),
            'inmuebles_activos' => DB::table('inmueble_carteras')->where('estatus_disponibilidad', 'Disponible')->count(),
            'zonas_activas'     => DB::table('zona_comercials')->where('activa', true)->count(),
            'leads_totales'     => DB::table('landing_leads')->count(),
        ];

        // leftJoin: los expedientes capturados desde el formulario no tienen tipo_tramite_id,
        // con join interno desaparecían del tablero.
        $ultimosExpedientes = DB::table('expedientes')
            ->leftJoin('tipo_tramites', 'expedientes.tipo_tramite_id', '=', 'tipo_tramites.id')
            ->leftJoin('users', 'expedientes.user_id', '=', 'users.id')
            ->select('expedientes.*', 'tipo_tramites.nombre as tramite_nombre', 'users.name as asesor_nombre')
            ->when($user->rol === 'asesor', fn($q) => $q->where('expedientes.user_id', $user->id))
            ->orderByDesc('expedientes.created_at')
            ->limit(8)
            ->get();

        return view('dashboard', compact('user', 'stats', 'ultimosExpedientes'));
    }
}