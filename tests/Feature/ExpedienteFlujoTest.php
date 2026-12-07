<?php

namespace Tests\Feature;

use App\Models\Expediente;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ExpedienteFlujoTest extends TestCase
{
    use RefreshDatabase;

    private function usuario(string $rol): User
    {
        return User::create([
            'name' => ucfirst($rol) . ' Prueba',
            'email' => $rol . uniqid() . '@test.mx',
            'password' => 'secret123',
            'rol' => $rol,
            'activo' => true,
        ]);
    }

    private function datosExpediente(array $extra = []): array
    {
        return array_merge([
            'tipo_operacion' => 'exclusiva_venta',
            'folio_crm' => 'CRM/001',
            'cliente_nombre' => 'Juan Pérez & Hijos',
            'cliente_telefono' => '4420000000',
            'tipo_identificacion' => '',
            'inmueble_titulo' => 'Casa 3/2 Juriquilla',
            'inmueble_direccion' => 'Av. Siempre Viva 742',
            'precio_inmueble' => 2500000,
            'tiene_gravamen' => '1',
            'porcentaje_comision' => 5,
        ], $extra);
    }

    private function crearExpedienteComo(User $asesor): Expediente
    {
        $this->actingAs($asesor)->post(route('expedientes.store'), $this->datosExpediente())
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        return Expediente::latest('id')->firstOrFail();
    }

    public function test_raiz_redirige_al_login(): void
    {
        $this->get('/')->assertRedirect(route('login'));
    }

    public function test_asesor_crea_expediente_con_checklist(): void
    {
        $asesor = $this->usuario('asesor');
        $exp = $this->crearExpedienteComo($asesor);

        $this->assertSame($asesor->id, (int) $exp->user_id);
        $this->assertSame('EN_INTEGRACION', $exp->estatus);
        $this->assertSame('INE', $exp->tipo_identificacion);
        $this->assertStringStartsWith('EXP-', $exp->folio);
        $this->assertCount(7, $exp->documentos);

        // Un segundo expediente con el mismo folio CRM no debe chocar con el índice único de 'folio'
        $this->actingAs($asesor)->post(route('expedientes.store'), $this->datosExpediente())->assertSessionHasNoErrors();
        $this->assertSame(2, Expediente::count());

        $this->actingAs($asesor)->get(route('expedientes.index'))->assertOk()->assertSee('Juan Pérez');
        $this->actingAs($asesor)->get(route('expedientes.show', $exp))->assertOk();
        $this->actingAs($asesor)->get(route('dashboard'))->assertOk()->assertSee('CRM/001');
    }

    public function test_flujo_completo_de_revision_y_contratos(): void
    {
        Storage::fake('local');
        $asesor = $this->usuario('asesor');
        $titulacion = $this->usuario('titulacion');
        $exp = $this->crearExpedienteComo($asesor);
        $doc = $exp->documentos()->first();

        $this->actingAs($asesor)
            ->post(route('expedientes.subir_doc', [$exp, $doc->id]), [
                'archivo' => UploadedFile::fake()->create('ine.pdf', 120, 'application/pdf'),
            ])->assertSessionHas('success');

        $doc->refresh();
        $this->assertNotNull($doc->ruta_archivo);
        $this->assertSame(120, $doc->peso_kb);
        $this->assertGreaterThan(0, $exp->fresh()->porcentaje_avance);

        $this->actingAs($asesor)->get(route('expedientes.ver_doc', $doc->id))->assertOk();

        $this->actingAs($asesor)->post(route('expedientes.enviar_revision', $exp))->assertSessionHas('success');
        $this->assertSame('EN_REVISION_ADMIN', $exp->fresh()->estatus);

        // El asesor no puede dictaminar
        $this->actingAs($asesor)
            ->post(route('admin.dictaminar_doc', $doc->id), ['decision' => 'aprobado'])
            ->assertForbidden();

        // Rechazo exige motivo
        $this->actingAs($titulacion)
            ->post(route('admin.dictaminar_doc', $doc->id), ['decision' => 'rechazado'])
            ->assertSessionHasErrors('observacion_admin');

        $this->actingAs($titulacion)
            ->post(route('admin.dictaminar_doc', $doc->id), ['decision' => 'rechazado', 'observacion_admin' => 'INE vencida'])
            ->assertSessionHas('success');
        $this->assertSame('rechazado', $doc->fresh()->estatus);
        $this->assertSame('CON_OBSERVACIONES', $exp->fresh()->estatus);
        $this->assertSame($titulacion->id, (int) $doc->fresh()->revisado_por);

        $this->actingAs($titulacion)
            ->post(route('admin.dictaminar_doc', $doc->id), ['decision' => 'aprobado'])
            ->assertSessionHas('success');
        $this->assertSame('aprobado', $doc->fresh()->estatus);
        $this->assertNull($doc->fresh()->observacion_admin);

        // Contratos: solo administración, y nombres de archivo seguros aunque el folio tenga '/'
        $this->actingAs($asesor)->get(route('admin.contrato_pdf', $exp))->assertForbidden();
        $this->actingAs($asesor)->get(route('admin.contrato_word', $exp))->assertForbidden();

        $pdf = $this->actingAs($titulacion)->get(route('admin.contrato_pdf', [$exp, 'doc' => 'carta']));
        $pdf->assertOk();
        $this->assertStringContainsString('RMA_CARTA_CRM_001.pdf', $pdf->headers->get('content-disposition'));

        $word = $this->actingAs($titulacion)->get(route('admin.contrato_word', $exp));
        $word->assertOk();
        $this->assertStringContainsString('Carta_Autorizacion_CRM_001.docx', $word->headers->get('content-disposition'));

        // El .docx debe ser XML válido aunque el nombre del cliente lleve '&'
        $zip = new \ZipArchive();
        $this->assertTrue($zip->open($word->baseResponse->getFile()->getPathname()) === true);
        $xml = $zip->getFromName('word/document.xml');
        $zip->close();
        $this->assertNotFalse(simplexml_load_string($xml), 'document.xml del .docx no es XML válido');
    }

    public function test_un_asesor_no_accede_a_expedientes_ajenos(): void
    {
        Storage::fake('local');
        $dueno = $this->usuario('asesor');
        $otro = $this->usuario('asesor');
        $exp = $this->crearExpedienteComo($dueno);
        $doc = $exp->documentos()->first();

        $this->actingAs($dueno)->post(route('expedientes.subir_doc', [$exp, $doc->id]), [
            'archivo' => UploadedFile::fake()->create('ine.pdf', 10, 'application/pdf'),
        ]);

        $this->actingAs($otro)->get(route('expedientes.show', $exp))->assertForbidden();
        $this->actingAs($otro)->get(route('expedientes.ver_doc', $doc->id))->assertForbidden();
        $this->actingAs($otro)->post(route('expedientes.enviar_revision', $exp))->assertForbidden();
        $this->actingAs($otro)->post(route('expedientes.subir_doc', [$exp, $doc->id]), [
            'archivo' => UploadedFile::fake()->create('x.pdf', 10, 'application/pdf'),
        ])->assertForbidden();

        $this->actingAs($this->usuario('marketing'))->get(route('expedientes.ver_doc', $doc->id))->assertForbidden();
    }

    public function test_marketing_actualiza_y_descarga_fichas(): void
    {
        Storage::fake('public');
        $exp = $this->crearExpedienteComo($this->usuario('asesor'));
        $mkt = $this->usuario('marketing');

        $this->actingAs($mkt)->get(route('marketing.fichas.index'))->assertOk();
        $this->actingAs($mkt)->get(route('marketing.fichas.edit', $exp))->assertOk();

        $this->actingAs($mkt)->post(route('marketing.fichas.update', $exp), [
            'inmueble_titulo' => 'Casa 3/2 Juriquilla',
            'precio_inmueble' => 2600000,
            'ben_categoria' => ['ESCUELAS'],
            'ben_lugar' => ['Colegio X'],
            'ben_km' => ['1 KM'],
            'ben_tiempo' => ['3 MIN'],
        ])->assertSessionHasNoErrors();

        $this->actingAs($mkt)->get(route('marketing.fichas.pdf_global', $exp))->assertOk();
        $this->actingAs($mkt)->get(route('marketing.fichas.pdf_tecnica', $exp))->assertOk();
    }
}
