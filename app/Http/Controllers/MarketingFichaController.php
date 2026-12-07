<?php

namespace App\Http\Controllers;

use App\Models\Expediente;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MarketingFichaController extends Controller
{
    public function index()
    {
        abort_unless(Auth::user()->puedeOperarMarketing(), 403);

        $expedientes = Expediente::with('asesor')
            ->orderByDesc('created_at')
            ->get();

        return view('marketing.fichas_index', compact('expedientes'));
    }

    public function edit(Expediente $expediente)
    {
        abort_unless(Auth::user()->puedeOperarMarketing(), 403);

        $beneficios = json_decode($expediente->beneficios_ubicacion_json, true) ?? [
            ['categoria' => 'VIALIDADES', 'lugar' => '', 'km' => '', 'tiempo' => ''],
            ['categoria' => 'EMPRESAS O PARQUES INDUSTRIALES', 'lugar' => '', 'km' => '', 'tiempo' => ''],
            ['categoria' => 'ESCUELAS', 'lugar' => '', 'km' => '', 'tiempo' => ''],
            ['categoria' => 'SUPERMERCADOS Y TIENDAS PEQUEÑAS', 'lugar' => '', 'km' => '', 'tiempo' => ''],
        ];

        return view('marketing.ficha_edit', compact('expediente', 'beneficios'));
    }

    public function update(Request $request, Expediente $expediente)
    {
        abort_unless(Auth::user()->puedeOperarMarketing(), 403);

        $data = $request->validate([
            'inmueble_titulo'       => 'required|string|max:255',
            'precio_inmueble'       => 'required|numeric|min:0',
            'superficie_construccion' => 'nullable|numeric',
            'superficie_terreno'    => 'nullable|numeric',
            'habitaciones'          => 'nullable|integer|min:0',
            'banos'                 => 'nullable|string|max:20',
            'estacionamientos'      => 'nullable|integer|min:0',
            'destacado_1'           => 'nullable|string|max:80',
            'destacado_2'           => 'nullable|string|max:80',
            'destacado_3'           => 'nullable|string|max:80',
            'descripcion_comercial' => 'nullable|string',
            'acepta_mascotas'       => 'nullable|string|max:80',
            'acepta_ninos'          => 'nullable|string|max:40',
            'costo_mantenimiento'   => 'nullable|numeric|min:0',
            'servicio_agua'         => 'nullable|string|max:150',
            'servicio_gas'          => 'nullable|string|max:150',
            'url_google_maps'       => 'nullable|url|max:500',
            'url_fotos_drive'       => 'nullable|url|max:500',
            'url_recorrido_360'     => 'nullable|url|max:500',
            'url_youtube'           => 'nullable|url|max:500',
            'url_ficha_tecnica'     => 'nullable|url|max:500',
            'foto_portada'          => 'nullable|image|max:8192',
            'foto_interior_1'       => 'nullable|image|max:8192',
            'foto_interior_2'       => 'nullable|image|max:8192',
            'foto_interior_3'       => 'nullable|image|max:8192',
            'foto_mapa'             => 'nullable|image|max:8192',
        ]);

        // Guardar imágenes en storage/app/public/fichas
        foreach (['foto_portada', 'foto_interior_1', 'foto_interior_2', 'foto_interior_3', 'foto_mapa'] as $campoFoto) {
            if ($request->hasFile($campoFoto)) {
                if ($expediente->$campoFoto) {
                    Storage::disk('public')->delete($expediente->$campoFoto);
                }
                $data[$campoFoto] = $request->file($campoFoto)->store("fichas/EXP-{$expediente->id}", 'public');
            }
        }

        // Guardar tabla de cercanías / beneficios de ubicación
        $beneficios = [];
        $categorias = $request->input('ben_categoria', []);
        $lugares = $request->input('ben_lugar', []);
        $kms = $request->input('ben_km', []);
        $tiempos = $request->input('ben_tiempo', []);

        foreach ($lugares as $i => $lugar) {
            if (!empty(trim($lugar))) {
                $beneficios[] = [
                    'categoria' => $categorias[$i] ?? 'VIALIDADES',
                    'lugar'     => trim($lugar),
                    'km'        => trim($kms[$i] ?? ''),
                    'tiempo'    => trim($tiempos[$i] ?? ''),
                ];
            }
        }
        $data['beneficios_ubicacion_json'] = json_encode($beneficios, JSON_UNESCAPED_UNICODE);

        $expediente->update($data);

        return back()->with('success', 'Información comercial y multimedia actualizada para generación de fichas.');
    }

    public function descargarFichaGlobal(Expediente $expediente)
    {
        abort_unless(Auth::user()->puedeOperarMarketing(), 403);

        $pdf = Pdf::loadView('marketing.pdf_ficha_global', [
            'exp' => $expediente,
        ])->setPaper([0, 0, 595.28, 1050], 'portrait');

        $nombre = 'FICHA_GLOBAL_' . $this->tituloArchivo($expediente) . '.pdf';
        return $pdf->download($nombre);
    }

    public function descargarFichaTecnica(Expediente $expediente)
    {
        abort_unless(Auth::user()->puedeOperarMarketing(), 403);

        $beneficios = collect(json_decode($expediente->beneficios_ubicacion_json, true) ?? [])
            ->groupBy('categoria');

        $pdf = Pdf::loadView('marketing.pdf_ficha_tecnica', [
            'exp' => $expediente,
            'beneficios' => $beneficios,
        ])->setPaper('letter', 'portrait');

        $nombre = 'FICHA_TECNICA_' . $this->tituloArchivo($expediente) . '.pdf';
        return $pdf->download($nombre);
    }

    /**
     * Título apto para nombre de archivo: un '/' o '\\' en el título (ej. "Casa 3/2") rompe la descarga.
     */
    private function tituloArchivo(Expediente $expediente): string
    {
        $titulo = Str::upper(Str::slug($expediente->inmueble_titulo ?: 'EXP-' . $expediente->id, '_'));

        return $titulo !== '' ? $titulo : 'EXP-' . $expediente->id;
    }
}