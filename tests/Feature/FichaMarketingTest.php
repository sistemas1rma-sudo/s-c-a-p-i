<?php

namespace Tests\Feature;

use App\Models\Expediente;
use App\Models\FichaMarketing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FichaMarketingTest extends TestCase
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
            'nombre' => 'Sendas Balcanes 145',
            'operacion' => 'Renta',
            'tipo_inmueble' => 'Departamento',
            'precio' => 7500,
            'zona' => 'Sendas Residencial',
            'incluye_mantenimiento' => 'Sí',
            'telefono_contacto' => '442 551 5347',
            'url_google_maps' => 'https://maps.app.goo.gl/hfBrZwtvdbDWHSdm9',
            'url_video' => 'https://youtube.com/shorts/p5nR82-Q8D4',
            'recamaras' => 2,
            'banos' => 1,
            'estacionamientos' => 1,
            'condominio' => 'Sí',
            'amueblado' => 'No',
            'acepta_mascotas' => 'Sí (1 mediana)',
            'acepta_ninos' => 'Sí',
            'perfil_profesional' => 'Familia - ejecutivos',
            'cupo_maximo' => 5,
            'terreno_m2' => 105,
            'construccion_m2' => 118.55,
            'prototipo' => 'Galeta',
            'materiales' => 'Concreto',
            'costo_mantenimiento' => '$1,200',
            'descripcion' => "Casa prototipo Galeta en dos plantas.\n\nEl desarrollo ofrece alberca y gimnasio.",
            'caracteristicas' => "Recámara principal con clóset\nCocina integral\nSala-comedor\nPatio trasero",
            'amenidades' => "Acceso controlado\nÁrea de juegos\nAlberca",
            'aval_sin_poliza' => 'No',
            'penalizacion_anticipada' => '2 meses',
            'facturacion' => 'No',
            'agua' => 'OOAM',
            'ben_categoria' => ['Vialidades', 'Escuelas', 'Vialidades', ''],
            'ben_lugar' => ['Autopista México–Querétaro 57', 'Colegio Altus', 'Circuito Universidades', ''],
            'ben_km' => ['2 km', '2.4 km', '2.5 km', ''],
            'ben_tiempo' => ['5 min', '5 min', '6 min', ''],
        ], $extra);
    }

    public function test_solo_marketing_y_gerencia_acceden(): void
    {
        $this->actingAs($this->usuario('asesor'))->get(route('marketing.propias.index'))->assertForbidden();
        $this->actingAs($this->usuario('titulacion'))->get(route('marketing.propias.create'))->assertForbidden();
        $this->actingAs($this->usuario('marketing'))->get(route('marketing.propias.create'))->assertOk();
        $this->actingAs($this->usuario('gerencia'))->get(route('marketing.propias.index'))->assertOk();
    }

    public function test_marketing_crea_ficha_aparte_de_expedientes_y_genera_ambas_fichas(): void
    {
        Storage::fake('local');
        $mkt = $this->usuario('marketing');

        $this->actingAs($mkt)->post(route('marketing.propias.store'), $this->datos([
            'fotos_nuevas' => [
                UploadedFile::fake()->image('portada.jpg'),
                UploadedFile::fake()->image('sala.jpg'),
            ],
            'foto_mapa' => UploadedFile::fake()->image('mapa.png'),
        ]))->assertSessionHasNoErrors()->assertRedirect();

        $ficha = FichaMarketing::firstOrFail();
        $this->assertSame(0, Expediente::count(), 'La ficha no debe crear expedientes');
        $this->assertSame($mkt->id, (int) $ficha->user_id);
        $this->assertCount(2, $ficha->fotos);
        $this->assertCount(3, $ficha->beneficios_ubicacion);
        $this->assertSame(['categoria' => 'Vialidades', 'lugar' => 'Autopista México–Querétaro 57', 'km' => '2 km', 'tiempo' => '5 min'], $ficha->beneficios_ubicacion[0]);
        $this->assertSame(['Vialidades', 'Escuelas'], array_keys($ficha->beneficiosAgrupados()));
        foreach ($ficha->fotos as $ruta) {
            Storage::disk('local')->assertExists($ruta);
            $this->assertStringStartsWith('fichas-marketing/FM-' . $ficha->id . '/', $ruta);
        }
        Storage::disk('local')->assertExists($ficha->foto_mapa);

        $this->actingAs($mkt)->get(route('marketing.propias.imprimir', [$ficha, 'global']))
            ->assertOk()
            ->assertSee('$7,500<small>.00</small>', false)
            ->assertSee('Incluye mantenimiento')
            ->assertSee('<strong>RENTA</strong>', false)
            ->assertSee('Habitaciones con clóset')
            ->assertSee('Espacio comedor')
            ->assertSee('Cocina integral')
            ->assertSee('Espacio sala')
            ->assertDontSee('PRECIO SUJETO A CAMBIO')
            ->assertSee('https://wa.me/524425515347', false)
            ->assertSee(route('marketing.propias.foto', [$ficha, 0]), false);

        $this->actingAs($mkt)->get(route('marketing.propias.imprimir', [$ficha, 'tecnica']))
            ->assertOk()
            ->assertSee('SENDAS BALCANES 145')
            ->assertSee('118.55')
            ->assertSee('Galeta')
            ->assertSee('Sí (1 mediana)')
            ->assertSee('2 meses')
            ->assertSee('Sí ($1,200)', false)
            ->assertSee('5 PERSONAS')
            ->assertSee('<p>Casa prototipo Galeta en dos plantas.</p>', false)
            ->assertSee('#pool', false)
            ->assertSee('Colegio Altus')
            ->assertSee('img/logo-rma-blanco.png', false)
            ->assertSee('Autopista México–Querétaro 57')
            ->assertSee('Acceso controlado')
            ->assertSee(route('marketing.propias.mapa', $ficha), false);

        $this->actingAs($mkt)->get(route('marketing.propias.foto', [$ficha, 1]))->assertOk();
        $this->actingAs($mkt)->get(route('marketing.propias.foto', [$ficha, 9]))->assertNotFound();
        $this->actingAs($mkt)->get(route('marketing.propias.index'))->assertOk()->assertSee('FM-' . $ficha->id);
        $this->actingAs($mkt)->get(route('marketing.propias.edit', $ficha))->assertOk()->assertSee('Sendas Balcanes 145');
    }

    public function test_caracteristicas_y_amenidades_se_capturan_como_lista_de_opciones(): void
    {
        Storage::fake('local');
        $mkt = $this->usuario('marketing');

        $this->actingAs($mkt)->post(route('marketing.propias.store'), $this->datos([
            'caracteristicas_lista' => ['Cocina integral', '', 'Sala', 'cocina integral', 'Patio trasero'],
            'amenidades_lista' => ['Alberca', 'Gym', 'Acceso controlado'],
        ]))->assertSessionHasNoErrors();

        $ficha = FichaMarketing::firstOrFail();
        $this->assertSame(['Cocina integral', 'Sala', 'Patio trasero'], $ficha->lineas('caracteristicas'));
        $this->assertSame(['Alberca', 'Gym', 'Acceso controlado'], $ficha->lineas('amenidades'));

        // 3 amenidades: se reparten en 3 columnas a todo el ancho
        $this->actingAs($mkt)->get(route('marketing.propias.imprimir', [$ficha, 'tecnica']))
            ->assertOk()
            ->assertSee('class="amen cols-3" style="--cols:3"', false)
            ->assertDontSee('PRECIO SUJETO A CAMBIO');

        $this->actingAs($mkt)->get(route('marketing.propias.edit', $ficha))
            ->assertOk()
            ->assertSee('name="amenidades_lista[]"', false)
            ->assertSee('value="Acceso controlado"', false)
            ->assertSee('<datalist id="opciones-caracteristicas">', false);
    }

    public function test_reordena_cambia_portada_quita_y_agrega_fotos(): void
    {
        Storage::fake('local');
        $mkt = $this->usuario('marketing');

        $this->actingAs($mkt)->post(route('marketing.propias.store'), $this->datos([
            'fotos_nuevas' => [
                UploadedFile::fake()->image('a.jpg'),
                UploadedFile::fake()->image('b.jpg'),
                UploadedFile::fake()->image('c.jpg'),
            ],
        ]))->assertSessionHasNoErrors();

        $ficha = FichaMarketing::firstOrFail();
        [$a, $b, $c] = $ficha->fotos;

        $this->actingAs($mkt)->put(route('marketing.propias.update', $ficha), $this->datos([
            'orden' => [$c, $a, $b],
            'portada' => $b,
            'quitar' => [$a],
            'fotos_nuevas' => [UploadedFile::fake()->image('d.jpg')],
        ]))->assertSessionHasNoErrors()->assertRedirect(route('marketing.propias.edit', $ficha));

        $fotos = $ficha->fresh()->fotos;
        $this->assertSame([$b, $c], array_slice($fotos, 0, 2));
        $this->assertCount(3, $fotos);
        Storage::disk('local')->assertMissing($a);
    }

    public function test_no_acepta_rutas_de_fotos_ajenas_ni_datos_invalidos(): void
    {
        Storage::fake('local');
        $mkt = $this->usuario('marketing');
        $this->actingAs($mkt)->post(route('marketing.propias.store'), $this->datos())->assertSessionHasNoErrors();
        $ficha = FichaMarketing::firstOrFail();

        $this->actingAs($mkt)->put(route('marketing.propias.update', $ficha), $this->datos([
            'quitar' => ['../../.env'],
        ]))->assertSessionHasErrors('quitar.0');

        $this->actingAs($mkt)->post(route('marketing.propias.store'), $this->datos([
            'precio' => 0,
            'operacion' => 'Traspaso',
            'url_video' => 'javascript:alert(1)',
        ]))->assertSessionHasErrors(['precio', 'operacion', 'url_video']);
    }

    public function test_duplicar_y_eliminar_ficha(): void
    {
        Storage::fake('local');
        $mkt = $this->usuario('marketing');
        $this->actingAs($mkt)->post(route('marketing.propias.store'), $this->datos([
            'fotos_nuevas' => [UploadedFile::fake()->image('a.jpg')],
        ]))->assertSessionHasNoErrors();
        $original = FichaMarketing::firstOrFail();

        $this->actingAs($mkt)->post(route('marketing.propias.duplicar', $original))->assertRedirect();
        $copia = FichaMarketing::latest('id')->firstOrFail();
        $this->assertNotSame($original->id, $copia->id);
        $this->assertSame('Sendas Balcanes 145 (copia)', $copia->nombre);
        $this->assertStringStartsWith('fichas-marketing/FM-' . $copia->id . '/', $copia->fotos[0]);
        Storage::disk('local')->assertExists($copia->fotos[0]);

        $this->actingAs($mkt)->delete(route('marketing.propias.destroy', $original))->assertRedirect(route('marketing.propias.index'));
        $this->assertModelMissing($original);
        Storage::disk('local')->assertMissing($original->fotos[0]);
        Storage::disk('local')->assertExists($copia->fotos[0]);
    }
}
