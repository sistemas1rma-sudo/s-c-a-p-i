<?php

namespace Tests\Feature;

use App\Models\FichaMarketing;
use App\Models\Landing;
use App\Models\LandingLead;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LandingTest extends TestCase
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

    private function datos(array $extra = []): array
    {
        return array_merge([
            'accion' => 'publicar',
            'nombre' => 'Zibatá · Iolita II',
            'slug' => 'zibata-iolita',
            'titulo' => 'Casa en renta',
            'modelo' => 'Galeta',
            'ubicacion' => 'El Marqués, Querétaro',
            'zona' => 'Zibatá',
            'renta' => 17500,
            'nota_precio' => 'Incluye mantenimiento',
            'descripcion' => "Casa de dos plantas.\n\nCon alberca y gimnasio.",
            'car_valor' => ['105 m²', '3', ''],
            'car_etiqueta' => ['Terreno', 'Habitaciones', ''],
            'amenidades_lista' => ['Alberca', 'Gym', ''],
            'video' => 'https://youtube.com/shorts/R8Ymlo8hRHc?feature=share',
            'whatsapp' => '52 442 422 9512',
            'mapa_url' => 'https://maps.app.goo.gl/uuS5mdW2riYKmFWQ9',
            'fotos_nuevas' => [UploadedFile::fake()->image('fachada.jpg'), UploadedFile::fake()->image('sala.jpg')],
            'pdf_tecnica' => UploadedFile::fake()->create('tecnica.pdf', 200, 'application/pdf'),
        ], $extra);
    }

    public function test_solo_marketing_y_gerencia_administran_landings_y_flyers(): void
    {
        $this->actingAs($this->usuario('asesor'))->get(route('marketing.landings.index'))->assertForbidden();
        $this->actingAs($this->usuario('asesor'))->get(route('marketing.flyers.index'))->assertForbidden();
        $mkt = $this->usuario('marketing');
        $this->actingAs($mkt)->get(route('marketing.landings.index'))->assertOk()
            ->assertSee('RMA Landing Studio')->assertSee('RMA FlyerExpress')->assertSee('RMA360°')->assertDontSee('SCAPI');
        $this->actingAs($mkt)->get(route('marketing.landings.create'))->assertOk()->assertSee('heic-to-1.6.7.js', false);
        $this->actingAs($mkt)->get(route('marketing.landings.prospectos'))->assertOk();
        $this->actingAs($mkt)->get(route('marketing.flyers.index'))->assertOk()->assertSee('Descargar PNG')
            ->assertSee(json_encode(asset('img/rma-serif-blanco.png')), false);
        $this->actingAs($this->usuario('gerencia'))->get(route('marketing.landings.index'))->assertOk();
    }

    public function test_crear_publicar_y_ver_landing_publica_con_sus_archivos(): void
    {
        Storage::fake('local');
        $mkt = $this->usuario('marketing');

        // Sin fotos no se puede publicar
        $this->actingAs($mkt)->post(route('marketing.landings.store'), $this->datos(['fotos_nuevas' => []]))
            ->assertSessionHasErrors('fotos_nuevas');

        $this->actingAs($mkt)->post(route('marketing.landings.store'), $this->datos())
            ->assertSessionHasNoErrors()->assertRedirect();

        $landing = Landing::firstOrFail();
        $this->assertTrue($landing->publicada);
        $this->assertSame('R8Ymlo8hRHc', $landing->video);
        $this->assertSame('524424229512', $landing->whatsapp);
        $this->assertSame([['105 m²', 'Terreno'], ['3', 'Habitaciones']], $landing->caracteristicas);
        $this->assertSame(['Alberca', 'Gym'], $landing->amenidades);
        $this->assertCount(2, $landing->fotos);
        $this->assertNotNull($landing->pdf_tecnica);

        auth()->logout();
        $this->get('/p/zibata-iolita')->assertOk()
            ->assertSee('Zibatá · Iolita II')
            ->assertSee('$17,500 MXN')
            ->assertSee('Incluye mantenimiento')
            ->assertSee('youtube-nocookie.com/embed/R8Ymlo8hRHc', false)
            ->assertSee('img/rma-serif-blanco.png', false)
            ->assertSee(json_encode('https://rmainmobiliaria.com.mx/'), false)
            ->assertSee(json_encode('https://propiedades.rmainmobiliaria.com.mx/Simulador/'), false)
            ->assertSee('Catálogo')->assertSee('Simulador')
            ->assertSee('https://wa.me/524424229512', false)
            ->assertSee('Descargar ficha técnica')
            ->assertSee('fonts/rma/rma-tipografia.css', false)
            ->assertDontSee('Precio sujeto a cambio');
        $this->get($landing->urlArchivo($landing->fotos[0]))->assertOk();
        $this->get($landing->urlArchivo($landing->pdf_tecnica))->assertOk();
        $this->get('/p/zibata-iolita/media/no-existe.jpg')->assertNotFound();

        // Borrador: deja de ser público, pero Marketing lo puede previsualizar
        $this->actingAs($mkt)->put(route('marketing.landings.update', $landing), $this->datos(['accion' => 'borrador', 'fotos_nuevas' => [], 'pdf_tecnica' => null]))
            ->assertSessionHasNoErrors();
        $this->assertFalse($landing->fresh()->publicada);
        $this->actingAs($mkt)->get(route('marketing.landings.vista_previa', $landing))->assertOk()->assertSee('BORRADOR');
        auth()->logout();
        $this->get('/p/zibata-iolita')->assertNotFound();
        $this->get($landing->urlArchivo($landing->fotos[0]))->assertNotFound();
    }

    public function test_url_unica_y_validaciones(): void
    {
        Storage::fake('local');
        $mkt = $this->usuario('marketing');
        $this->actingAs($mkt)->post(route('marketing.landings.store'), $this->datos())->assertSessionHasNoErrors();

        $this->actingAs($mkt)->post(route('marketing.landings.store'), $this->datos([
            'slug' => 'zibata-iolita',
            'whatsapp' => '123',
            'video' => 'https://vimeo.com/123',
            'mapa_url' => 'http://maps.google.com',
            'pixel' => 'abc',
        ]))->assertSessionHasErrors(['slug', 'whatsapp', 'video', 'mapa_url', 'pixel']);

        $this->actingAs($mkt)->post(route('marketing.landings.store'), $this->datos(['slug' => 'Con Espacios']))
            ->assertSessionHasErrors('slug');
    }

    public function test_landing_desde_ficha_copia_datos_y_fotos(): void
    {
        Storage::fake('local');
        $mkt = $this->usuario('marketing');
        $this->actingAs($mkt)->post(route('marketing.propias.store'), [
            'nombre' => 'Sendas Balcanes 145', 'operacion' => 'Renta', 'tipo_inmueble' => 'Departamento', 'precio' => 7500,
            'zona' => 'Sendas Residencial', 'incluye_mantenimiento' => 'Sí',
            'url_video' => 'https://youtube.com/shorts/p5nR82-Q8D4', 'recamaras' => 2, 'banos' => 1, 'terreno_m2' => 90,
            'condominio' => 'Sí', 'amueblado' => 'No', 'aval_sin_poliza' => 'No', 'facturacion' => 'No',
            'descripcion' => 'Departamento iluminado.', 'amenidades_lista' => ['Alberca'],
            'fotos_nuevas' => [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.jpg')],
        ])->assertSessionHasNoErrors();
        $ficha = FichaMarketing::firstOrFail();

        $this->actingAs($mkt)->post(route('marketing.landings.desde_ficha', $ficha))->assertRedirect();
        $landing = Landing::firstOrFail();

        $this->assertFalse($landing->publicada);
        $this->assertSame($ficha->id, $landing->ficha_marketing_id);
        $this->assertSame('sendas-balcanes-145', $landing->slug);
        $this->assertSame('Departamento en renta', $landing->titulo);
        $this->assertEquals(7500, $landing->renta);
        $this->assertSame('Incluye mantenimiento', $landing->nota_precio);
        $this->assertSame('p5nR82-Q8D4', $landing->video);
        $this->assertSame('524425515347', $landing->whatsapp);
        $this->assertContains(['90 m²', 'Terreno'], $landing->caracteristicas);
        $this->assertSame(['Alberca'], $landing->amenidades);
        $this->assertCount(2, $landing->fotos);
        foreach ($landing->fotos as $ruta) {
            $this->assertStringStartsWith('landings/L-' . $landing->id . '/', $ruta);
            Storage::disk('local')->assertExists($ruta);
        }
        // Las fotos de la ficha siguen intactas
        Storage::disk('local')->assertExists($ficha->fotos[0]);

        // Una segunda landing de la misma ficha recibe otra URL
        $this->actingAs($mkt)->post(route('marketing.landings.desde_ficha', $ficha));
        $this->assertSame('sendas-balcanes-145-2', Landing::latest('id')->first()->slug);

        // El flyer se llena con la misma ficha
        $this->actingAs($mkt)->get(route('marketing.flyers.index', ['ficha' => $ficha->id]))->assertOk()
            ->assertSee('value="7500"', false)
            ->assertSee(trim(json_encode($ficha->urlFoto($ficha->fotos[0])), '"'), false);
    }

    public function test_botones_whatsapp_registran_en_incrementa_y_formulario_viejo_esta_cerrado(): void
    {
        Storage::fake('local');
        $mkt = $this->usuario('marketing');
        $this->actingAs($mkt)->post(route('marketing.landings.store'), $this->datos());
        $landing = Landing::firstOrFail();
        auth()->logout();

        $mensaje = 'Hola, me interesa esta propiedad: Zibatá · Iolita II. Renta: $17,500 MXN. Referencia: zibata-iolita. Me gustaría recibir más información.';
        $html = $this->get('/p/zibata-iolita')->assertOk()
            // Sin formulario de prospectos
            ->assertDontSee('id="lead"', false)
            ->assertDontSee('Solicitar información')
            // Botón verde debajo de "Explora la propiedad", con el mensaje de esta landing
            ->assertSee('Me interesa esta propiedad')
            ->assertSee('https://wa.me/524424229512?text=' . rawurlencode($mensaje), false)
            // Catálogo y Simulador: mensajes fijos y destino después de WhatsApp
            ->assertSee('https://wa.me/524424229512?text=' . rawurlencode(config('rma.mensajes_whatsapp.catalogo')), false)
            ->assertSee('https://wa.me/524424229512?text=' . rawurlencode(config('rma.mensajes_whatsapp.simulador')), false)
            ->assertSee(json_encode('https://rmainmobiliaria.com.mx/'), false)
            ->assertSee(json_encode('https://propiedades.rmainmobiliaria.com.mx/Simulador/'), false)
            // Formulario oculto de IncrementaCRM
            ->assertSee('action="https://incrementacrm.com/api/widget/web-form/d5ffabbf01234f67d1adb49be46204ea33ef3ddf"', false)
            ->assertSee('name="data[Client][cual_es_la_propiedad_que_te_intereso_mas]"', false)
            ->getContent();
        $this->assertLessThan(strpos($html, 'class="btn-wa'), strpos($html, 'Explora la propiedad'));

        // Vista previa: avisa que no se registra en el CRM
        $this->actingAs($mkt)->get(route('marketing.landings.vista_previa', $landing))->assertOk()
            ->assertSee('no se registran en IncrementaCRM');
        auth()->logout();

        // El endpoint del formulario anterior ya no guarda nada (incluye landings exportadas antes)
        $url = route('landings.prospecto', $landing->slug);
        $datos = ['nombre' => 'Ana', 'apellidos' => 'López', 'telefono' => '442 123 4567', 'email' => 'ana@correo.mx', 'consentimiento' => '1'];
        $this->withHeaders(['Origin' => 'https://www.rmainmobiliaria.com.mx', 'Accept' => 'application/json'])
            ->post($url, $datos)->assertStatus(410)->assertHeader('Access-Control-Allow-Origin', '*');
        $this->options($url)->assertNoContent();
        $this->assertSame(0, LandingLead::count());

        // Los prospectos históricos siguen visibles y exportables (sin fórmulas en CSV)
        LandingLead::create(['landing_id' => $landing->id, 'landing_slug' => $landing->slug, 'nombre' => 'Ana', 'apellidos' => 'López', 'email' => 'ana@correo.mx', 'telefono' => '4421234567']);
        LandingLead::create(['landing_id' => $landing->id, 'landing_slug' => $landing->slug, 'nombre' => '=HYPERLINK("x")', 'telefono' => '4420000000']);
        $this->actingAs($mkt)->get(route('marketing.landings.prospectos'))->assertOk()->assertSee('Ana López');
        $csv = $this->actingAs($mkt)->get(route('marketing.landings.prospectos_csv'))->assertOk()->getContent();
        $this->assertStringContainsString('ana@correo.mx', $csv);
        $this->assertStringContainsString("\"'=HYPERLINK", $csv);
    }

    public function test_exportar_zip_para_hostinger_publica_y_usa_rutas_relativas(): void
    {
        Storage::fake('local');
        $mkt = $this->usuario('marketing');
        $this->actingAs($mkt)->post(route('marketing.landings.store'), $this->datos(['accion' => 'borrador']));
        $landing = Landing::firstOrFail();
        $this->assertFalse($landing->publicada);

        $respuesta = $this->actingAs($mkt)->get(route('marketing.landings.exportar', $landing))->assertOk();
        $this->assertTrue($landing->fresh()->publicada);

        $zip = new \ZipArchive();
        $zip->open($respuesta->baseResponse->getFile()->getPathname());
        $html = $zip->getFromName('index.html');
        $this->assertNotFalse($zip->locateName('assets/foto-1.jpg'));
        $this->assertNotFalse($zip->locateName('assets/foto-2.jpg'));
        $this->assertNotFalse($zip->locateName('assets/ficha-tecnica.pdf'));
        $this->assertNotFalse($zip->locateName('assets/logo-rma.png'));
        $this->assertNotFalse($zip->locateName('assets/fonts/rma-tipografia.css'));
        $this->assertNotFalse($zip->locateName('LEEME.txt'));
        $this->assertStringContainsString(json_encode('./assets/foto-1.jpg'), $html);
        $this->assertStringContainsString('./assets/fonts/rma-tipografia.css', $html);
        $this->assertStringContainsString('incrementacrm.com/api/widget/web-form/', $html);
        $this->assertStringContainsString('Me interesa esta propiedad', $html);
        $zip->close();
    }

    public function test_duplicar_y_eliminar_landing_conserva_prospectos(): void
    {
        Storage::fake('local');
        $mkt = $this->usuario('marketing');
        $this->actingAs($mkt)->post(route('marketing.landings.store'), $this->datos());
        $original = Landing::firstOrFail();
        LandingLead::create(['landing_id' => $original->id, 'landing_slug' => $original->slug, 'nombre' => 'Luis', 'telefono' => '4421112233']);

        $this->actingAs($mkt)->post(route('marketing.landings.duplicar', $original))->assertRedirect();
        $copia = Landing::latest('id')->firstOrFail();
        $this->assertSame('zibata-iolita-copia', $copia->slug);
        $this->assertFalse($copia->publicada);
        $this->assertCount(2, $copia->fotos);
        Storage::disk('local')->assertExists($copia->pdf_tecnica);

        $this->actingAs($mkt)->delete(route('marketing.landings.destroy', $original))->assertRedirect(route('marketing.landings.index'));
        $this->assertModelMissing($original);
        Storage::disk('local')->assertMissing($original->fotos[0]);
        Storage::disk('local')->assertExists($copia->fotos[0]);
        $this->assertSame(1, LandingLead::count());
        $this->assertNull(LandingLead::first()->landing_id);
    }
}
