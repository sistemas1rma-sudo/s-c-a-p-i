<?php

namespace App\Http\Controllers;

use App\Models\Expediente;
use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use Illuminate\Http\Request;

class AdminContratoController extends Controller
{
    public function descargarPdf(Expediente $expediente, Request $request)
    {
        $expediente->load('asesor', 'documentos');
        $tipoDocumento = $request->query('doc', 'completo'); // 'ficha', 'carta', 'completo'

        $pdf = Pdf::loadView('contratos.plantilla_pdf', [
            'exp' => $expediente,
            'tipoDocumento' => $tipoDocumento,
        ])->setPaper('letter', 'portrait');

        $nombreArchivo = 'RMA_' . strtoupper($tipoDocumento) . '_' . ($expediente->folio_crm ?? 'EXP-' . $expediente->id) . '.pdf';
        return $pdf->download($nombreArchivo);
    }

    public function descargarWord(Expediente $expediente)
    {
        $expediente->load('asesor');
        $phpWord = new PhpWord();
        $phpWord->setDefaultFontName('Arial');
        $phpWord->setDefaultFontSize(10);

        $section = $phpWord->addSection([
            'marginTop' => 700,
            'marginBottom' => 700,
            'marginLeft' => 850,
            'marginRight' => 850,
        ]);

        // Título
        $section->addText('CARTA DE AUTORIZACIÓN PARA VENTA', ['bold' => true, 'size' => 13, 'color' => '6F1D1B'], ['alignment' => 'center']);
        $section->addText('RMA INMOBILIARIA | Licencia Inmobiliaria AI-01059', ['bold' => true, 'size' => 9, 'color' => '555555'], ['alignment' => 'center']);
        $section->addTextBreak(1);

        $fechaHoy = now()->locale('es')->translatedFormat('d \d\e F \d\e Y');
        $section->addText("Santiago de Querétaro, Qro., a {$fechaHoy}.", [], ['alignment' => 'right']);
        $section->addTextBreak(1);

        // Proemio
        $proemio = "Por medio de la presente, el(la) C. {$expediente->cliente_nombre} (en adelante \"EL CLIENTE\"), "
            . "identificado(a) con {$expediente->tipo_identificacion} número " . ($expediente->numero_identificacion ?? '__________') . ", "
            . "autoriza a RMA INMOBILIARIA, representada por Miguel Alejandro Rebollo Sánchez con Licencia Inmobiliaria AI-01059 "
            . "(en adelante \"EL PROFESIONAL INMOBILIARIO\"), para promover y gestionar la venta del inmueble ubicado en: "
            . "{$expediente->inmueble_direccion}.";
        $section->addText($proemio, [], ['alignment' => 'both']);
        $section->addTextBreak(1);

        // Declaraciones Jurídicas
        $section->addText('DECLARACIONES DEL INMUEBLE', ['bold' => true, 'size' => 10, 'color' => '6F1D1B']);
        $escrituraTxt = "1. Acredita la propiedad mediante Escritura Pública número " . ($expediente->numero_escritura ?? '_______')
            . " de fecha " . ($expediente->fecha_escritura ? $expediente->fecha_escritura->format('d/m/Y') : '___/___/____')
            . ", pasada ante la fe del Lic. " . ($expediente->notario_nombre ?? '____________________')
            . ", Titular de la Notaría Pública número " . ($expediente->numero_notaria ?? '___')
            . " de " . ($expediente->ciudad_notaria ?? 'Querétaro')
            . ", inscrita en el Registro Público de la Propiedad bajo la Partida/Folio: " . ($expediente->partida_rpp ?? '__________') . ".";
        $section->addText($escrituraTxt, [], ['alignment' => 'both']);

        $gravamenTxt = $expediente->tiene_gravamen
            ? "2. Gravamen: El inmueble reporta un gravamen vigente por $" . number_format($expediente->monto_gravamen, 2) . " MXN con " . ($expediente->institucion_gravamen ?? 'institución acreedora') . "."
            : "2. Gravamen: El inmueble se encuentra libre de todo gravamen y al corriente en el pago de sus contribuciones (Clave Catastral: " . ($expediente->clave_catastral ?? 'N/A') . ").";
        $section->addText($gravamenTxt, [], ['alignment' => 'both']);
        $section->addTextBreak(1);

        // Cláusulas principales
        $section->addText('CLÁUSULAS', ['bold' => true, 'size' => 10, 'color' => '6F1D1B']);
        $precioProp = number_format($expediente->precio_inmueble, 2);
        $precioMin = number_format($expediente->precio_minimo ?? $expediente->precio_inmueble, 2);
        $apartado = number_format($expediente->monto_apartado ?? 20000, 2);

        $section->addText("PRIMERA (PRECIO): El precio de venta propuesto es de \${$precioProp} MXN, estableciéndose como precio mínimo aceptado por EL CLIENTE la cantidad de \${$precioMin} MXN.", [], ['alignment' => 'both']);
        $section->addText("SEGUNDA (APARTADO Y GESTIÓN): EL PROFESIONAL INMOBILIARIO queda facultado para recibir ofertas por escrito acompañadas de un apartado de hasta \${$apartado} MXN en calidad de depositario.", [], ['alignment' => 'both']);
        $section->addText("TERCERA (HONORARIOS): EL CLIENTE cubrirá a RMA INMOBILIARIA por concepto de honorarios profesionales el {$expediente->porcentaje_comision}% más IVA sobre el precio final de cierre de la operación, pagaderos al momento de la firma de la escritura pública o contrato privado de compraventa.", [], ['alignment' => 'both']);
        $section->addText("CUARTA (PROSPECTOS REGISTRADOS): En caso de que EL CLIENTE cierre operación directa con algún prospecto previamente registrado por EL PROFESIONAL INMOBILIARIO dentro de los 12 meses siguientes al término de esta autorización, subsistirá la obligación de pago de honorarios.", [], ['alignment' => 'both']);

        if ($expediente->clausulas_especificas) {
            $section->addText("QUINTA (ACUERDOS ADICIONALES): {$expediente->clausulas_especificas}", [], ['alignment' => 'both']);
        }

        $section->addTextBreak(2);

        // Firmas
        $table = $section->addTable(['width' => 100 * 50, 'unit' => 'pct']);
        $table->addRow();
        $cell1 = $table->addCell(5000);
        $cell1->addText("_______________________________", [], ['alignment' => 'center']);
        $cell1->addText($expediente->cliente_nombre, ['bold' => true], ['alignment' => 'center']);
        $cell1->addText("EL CLIENTE / PROPIETARIO", ['size' => 8], ['alignment' => 'center']);

        $cell2 = $table->addCell(5000);
        $cell2->addText("_______________________________", [], ['alignment' => 'center']);
        $cell2->addText("Miguel Alejandro Rebollo Sánchez", ['bold' => true], ['alignment' => 'center']);
        $cell2->addText("RMA INMOBILIARIA (Lic. AI-01059)", ['size' => 8], ['alignment' => 'center']);

        $fileName = 'Carta_Autorizacion_' . ($expediente->folio_crm ?? 'EXP-' . $expediente->id) . '.docx';
        $tempPath = storage_path('app/' . $fileName);
        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
        $objWriter->save($tempPath);

        return response()->download($tempPath)->deleteFileAfterSend(true);
    }
}