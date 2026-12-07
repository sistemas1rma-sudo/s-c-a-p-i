<?php

namespace App\Http\Controllers;

use App\Models\Expediente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ExpedienteController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $expedientes = Expediente::with('asesor')
            ->when($user->rol === 'asesor', fn($q) => $q->where('user_id', $user->id))
            ->orderByDesc('created_at')
            ->get();

        return view('expedientes.index', compact('expedientes', 'user'));
    }

    public function create()
    {
        return view('expedientes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tipo_operacion' => 'required|in:exclusiva_venta,no_exclusiva_venta,renta',
            'folio_crm' => 'nullable|string|max:50',
            'cliente_nombre' => 'required|string|max:255',
            'tipo_identificacion' => 'nullable|string|max:50',
            'numero_identificacion' => 'nullable|string|max:100',
            'cliente_telefono' => 'required|string|max:30',
            'telefono_fijo' => 'nullable|string|max:30',
            'cliente_email' => 'nullable|email|max:255',
            'estado_civil' => 'nullable|string|max:100',
            'nombre_conyuge' => 'nullable|string|max:255',
            'cliente_direccion' => 'nullable|string|max:500',
            'domicilio_notificaciones' => 'nullable|string|max:500',
            'inmueble_titulo' => 'required|string|max:255',
            'inmueble_direccion' => 'required|string|max:500',
            'tipo_inmueble' => 'nullable|string|max:100',
            'numero_escritura' => 'nullable|string|max:100',
            'fecha_escritura' => 'nullable|date',
            'notario_nombre' => 'nullable|string|max:255',
            'numero_notaria' => 'nullable|string|max:50',
            'ciudad_notaria' => 'nullable|string|max:100',
            'partida_rpp' => 'nullable|string|max:150',
            'clave_catastral' => 'nullable|string|max:100',
            'superficie_terreno' => 'nullable|numeric',
            'superficie_construccion' => 'nullable|numeric',
            'precio_inmueble' => 'required|numeric|min:0',
            'precio_minimo' => 'nullable|numeric|min:0',
            'monto_apartado' => 'nullable|numeric|min:0',
            'antiguedad' => 'nullable|string|max:100',
            'constructora' => 'nullable|string|max:150',
            'prototipo' => 'nullable|string|max:150',
            'costo_mantenimiento' => 'nullable|numeric|min:0',
            'tiene_gravamen' => 'nullable|boolean',
            'monto_gravamen' => 'nullable|numeric|min:0',
            'institucion_gravamen' => 'nullable|string|max:150',
            'regimen_condominal' => 'nullable|boolean',
            'proveedor_internet' => 'nullable|string|max:150',
            'servicio_agua' => 'nullable|string|max:150',
            'servicio_gas' => 'nullable|string|max:150',
            'con_muebles' => 'nullable|boolean',
            'llaves_entregadas' => 'nullable|string|max:255',
            'banco_titular' => 'nullable|string|max:255',
            'banco_institucion' => 'nullable|string|max:150',
            'banco_cuenta' => 'nullable|string|max:50',
            'banco_tarjeta' => 'nullable|string|max:50',
            'banco_clabe' => 'nullable|string|max:18',
            'porcentaje_comision' => 'nullable|numeric|min:0|max:100',
            'clausulas_especificas' => 'nullable|string',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['estatus'] = 'borrador';
        $validated['folio'] = $validated['folio_crm'] ?? 'EXP-' . now()->format('YmdHis');
        $validated['monto_operacion'] = $validated['precio_inmueble'] ?? 0;
        $validated['tiene_gravamen'] = $request->boolean('tiene_gravamen');
        $validated['regimen_condominal'] = $request->boolean('regimen_condominal');
        $validated['con_muebles'] = $request->boolean('con_muebles');

        $expediente = Expediente::create($validated);

        // Crear checklist base automático
        $documentosBase = [
            'Identificación Oficial (INE / Pasaporte)',
            'Escritura Pública del Inmueble',
            'Recibo de Impuesto Predial Vigente',
            'Comprobante de Domicilio (Agua / Luz)',
            'Constancia de Situación Fiscal (CSF)',
            'Acta de Matrimonio (si aplica sociedad conyugal)',
            'Estado de Cuenta Bancario (Carátula CLABE)',
        ];

        foreach ($documentosBase as $doc) {
            $expediente->documentos()->create([
                'nombre_documento' => $doc,
                'estatus' => 'pendiente',
            ]);
        }

        return redirect()->route('expedientes.show', $expediente)
            ->with('success', 'Ficha interna y expediente creados correctamente.');
    }

    public function show(Expediente $expediente)
    {
        $user = Auth::user();
        if ($user->rol === 'asesor' && $expediente->user_id !== $user->id) {
            abort(403, 'No tienes permiso para ver este expediente.');
        }

        $expediente->load('asesor', 'documentos');
        return view('expedientes.show', compact('expediente', 'user'));
    }

    public function subirDocumento(Request $request, Expediente $expediente, $documentoId)
    {
        $request->validate([
            'archivo' => 'required|file|mimes:pdf,jpg,jpeg,png|max:15360',
        ]);

        $doc = $expediente->documentos()->findOrFail($documentoId);

        if ($doc->ruta_archivo) {
            Storage::delete($doc->ruta_archivo);
        }

        $ruta = $request->file('archivo')->store("expedientes/EXP-{$expediente->id}");

        $doc->update([
            'ruta_archivo' => $ruta,
            'nombre_original' => $request->file('archivo')->getClientOriginalName(),
            'estatus' => 'pendiente',
            'observacion_admin' => null,
        ]);

        return back()->with('success', "Documento '{$doc->nombre_documento}' cargado correctamente.");
    }

    public function verDocumento($docId)
    {
        $doc = DB::table('expediente_documentos')->where('id', $docId)->first();
        abort_if(!$doc || !Storage::exists($doc->ruta_archivo), 404);

        return Storage::response($doc->ruta_archivo, $doc->nombre_original);
    }

    public function enviarRevision(Expediente $expediente)
    {
        $expediente->update(['estatus' => 'EN_REVISION_ADMIN']);

        return back()->with('success', 'Expediente turnado a Titulación y Recepción para revisión.');
    }
}