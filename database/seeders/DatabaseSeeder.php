<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Crear usuarios de prueba para los 5 roles
        $usuarios = [
            [
                'name' => 'Dirección General RMA',
                'email' => 'gerencia@rmainmobiliaria.com.mx',
                'password' => Hash::make('12345678'),
                'rol' => 'gerencia',
                'telefono' => '4421311509',
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Carlos Mendoza (Asesor)',
                'email' => 'asesor@rmainmobiliaria.com.mx',
                'password' => Hash::make('12345678'),
                'rol' => 'asesor',
                'telefono' => '4421000001',
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Ana Sofía Marketing',
                'email' => 'marketing@rmainmobiliaria.com.mx',
                'password' => Hash::make('12345678'),
                'rol' => 'marketing',
                'telefono' => '4421000002',
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Lic. Laura Titulación',
                'email' => 'titulacion@rmainmobiliaria.com.mx',
                'password' => Hash::make('12345678'),
                'rol' => 'titulacion',
                'telefono' => '4421000003',
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Mariana Recepción',
                'email' => 'recepcion@rmainmobiliaria.com.mx',
                'password' => Hash::make('12345678'),
                'rol' => 'recepcion',
                'telefono' => '4421000004',
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];
        DB::table('users')->insert($usuarios);

        // 2. Crear los 5 Tipos de Trámite
        $tramites = [
            ['nombre' => 'Compra', 'slug' => 'compra', 'descripcion' => 'Expediente de cliente comprador y validación de operación.', 'activo' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Venta', 'slug' => 'venta', 'descripcion' => 'Expediente de propietario vendedor y documentación legal del inmueble.', 'activo' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Renta', 'slug' => 'renta', 'descripcion' => 'Expediente de arrendamiento (arrendatario, aval y póliza jurídica).', 'activo' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Renovación', 'slug' => 'renovacion', 'descripcion' => 'Actualización de contrato vigente y validación de vigencia documental.', 'activo' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Exclusiva', 'slug' => 'exclusiva', 'descripcion' => 'Captación en exclusiva de inmueble para comercialización.', 'activo' => true, 'created_at' => now(), 'updated_at' => now()],
        ];
        DB::table('tipo_tramites')->insert($tramites);

        $compraId = DB::table('tipo_tramites')->where('slug', 'compra')->value('id');
        $ventaId = DB::table('tipo_tramites')->where('slug', 'venta')->value('id');
        $rentaId = DB::table('tipo_tramites')->where('slug', 'renta')->value('id');
        $renovacionId = DB::table('tipo_tramites')->where('slug', 'renovacion')->value('id');
        $exclusivaId = DB::table('tipo_tramites')->where('slug', 'exclusiva')->value('id');

        // 3. Crear Checklist de Requisitos de prueba por trámite
        $requisitos = [
            // Compra
            ['tipo_tramite_id' => $compraId, 'nombre_documento' => 'Identificación Oficial Vigente (INE / Pasaporte)', 'es_obligatorio' => true, 'extensiones_permitidas' => 'pdf,jpg,jpeg,png', 'peso_maximo_kb' => 5120, 'orden' => 1],
            ['tipo_tramite_id' => $compraId, 'nombre_documento' => 'Comprobante de Domicilio (no mayor a 3 meses)', 'es_obligatorio' => true, 'extensiones_permitidas' => 'pdf,jpg,jpeg,png', 'peso_maximo_kb' => 5120, 'orden' => 2],
            ['tipo_tramite_id' => $compraId, 'nombre_documento' => 'Constancia de Situación Fiscal (CSF)', 'es_obligatorio' => true, 'extensiones_permitidas' => 'pdf', 'peso_maximo_kb' => 5120, 'orden' => 3],
            ['tipo_tramite_id' => $compraId, 'nombre_documento' => 'Carta de Aprobación de Crédito / Estado de Cuenta', 'es_obligatorio' => false, 'extensiones_permitidas' => 'pdf', 'peso_maximo_kb' => 8192, 'orden' => 4],

            // Venta
            ['tipo_tramite_id' => $ventaId, 'nombre_documento' => 'Identificación Oficial del Propietario (INE)', 'es_obligatorio' => true, 'extensiones_permitidas' => 'pdf,jpg,jpeg,png', 'peso_maximo_kb' => 5120, 'orden' => 1],
            ['tipo_tramite_id' => $ventaId, 'nombre_documento' => 'Escritura Pública / Título de Propiedad', 'es_obligatorio' => true, 'extensiones_permitidas' => 'pdf', 'peso_maximo_kb' => 15360, 'orden' => 2],
            ['tipo_tramite_id' => $ventaId, 'nombre_documento' => 'Boleta Predial Pagada (Año en curso)', 'es_obligatorio' => true, 'extensiones_permitidas' => 'pdf,jpg,jpeg,png', 'peso_maximo_kb' => 5120, 'orden' => 3],
            ['tipo_tramite_id' => $ventaId, 'nombre_documento' => 'Constancia de Situación Fiscal del Propietario', 'es_obligatorio' => true, 'extensiones_permitidas' => 'pdf', 'peso_maximo_kb' => 5120, 'orden' => 4],

            // Renta
            ['tipo_tramite_id' => $rentaId, 'nombre_documento' => 'Identificación Oficial del Arrendatario (INE / Pasaporte)', 'es_obligatorio' => true, 'extensiones_permitidas' => 'pdf,jpg,jpeg,png', 'peso_maximo_kb' => 5120, 'orden' => 1],
            ['tipo_tramite_id' => $rentaId, 'nombre_documento' => 'Comprobante de Ingresos (Últimos 3 recibos de nómina o estados de cuenta)', 'es_obligatorio' => true, 'extensiones_permitidas' => 'pdf', 'peso_maximo_kb' => 10240, 'orden' => 2],
            ['tipo_tramite_id' => $rentaId, 'nombre_documento' => 'Comprobante de Domicilio Actual', 'es_obligatorio' => true, 'extensiones_permitidas' => 'pdf,jpg,jpeg,png', 'peso_maximo_kb' => 5120, 'orden' => 3],
            ['tipo_tramite_id' => $rentaId, 'nombre_documento' => 'Constancia de Situación Fiscal (CSF)', 'es_obligatorio' => true, 'extensiones_permitidas' => 'pdf', 'peso_maximo_kb' => 5120, 'orden' => 4],
            ['tipo_tramite_id' => $rentaId, 'nombre_documento' => 'Documentación de Aval / Obligado Solidario (INE y Escritura libre de gravamen)', 'es_obligatorio' => false, 'extensiones_permitidas' => 'pdf,jpg,jpeg,png', 'peso_maximo_kb' => 15360, 'orden' => 5],

            // Exclusiva
            ['tipo_tramite_id' => $exclusivaId, 'nombre_documento' => 'INE del Propietario / Representante Legal', 'es_obligatorio' => true, 'extensiones_permitidas' => 'pdf,jpg,jpeg,png', 'peso_maximo_kb' => 5120, 'orden' => 1],
            ['tipo_tramite_id' => $exclusivaId, 'nombre_documento' => 'Carátula de Escritura o Antecedente Registral', 'es_obligatorio' => true, 'extensiones_permitidas' => 'pdf', 'peso_maximo_kb' => 10240, 'orden' => 2],
            ['tipo_tramite_id' => $exclusivaId, 'nombre_documento' => 'Recibo de Luz o Agua reciente', 'es_obligatorio' => true, 'extensiones_permitidas' => 'pdf,jpg,jpeg,png', 'peso_maximo_kb' => 5120, 'orden' => 3],

            // Renovación
            ['tipo_tramite_id' => $renovacionId, 'nombre_documento' => 'Identificación Oficial Vigente', 'es_obligatorio' => true, 'extensiones_permitidas' => 'pdf,jpg,jpeg,png', 'peso_maximo_kb' => 5120, 'orden' => 1],
            ['tipo_tramite_id' => $renovacionId, 'nombre_documento' => 'Contrato Anterior Firmado', 'es_obligatorio' => true, 'extensiones_permitidas' => 'pdf', 'peso_maximo_kb' => 10240, 'orden' => 2],
            ['tipo_tramite_id' => $renovacionId, 'nombre_documento' => 'Comprobante de Domicilio Actualizado', 'es_obligatorio' => true, 'extensiones_permitidas' => 'pdf,jpg,jpeg,png', 'peso_maximo_kb' => 5120, 'orden' => 3],
        ];

        foreach ($requisitos as &$req) {
            $req['created_at'] = now();
            $req['updated_at'] = now();
        }
        DB::table('plantilla_requisitos')->insert($requisitos);

        // 4. Crear Zonas Comerciales iniciales para Marketing
        $zonas = [
            [
                'nombre' => 'Corregidora',
                'slug_subdominio' => 'corregidora',
                'titulo_hero' => 'Propiedades Exclusivas en Corregidora, Querétaro',
                'subtitulo_hero' => 'Encuentra tu próximo hogar o inversión con asesoría personalizada de RMA Inmobiliaria.',
                'whatsapp_guardia' => '524421311509',
                'activa' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Juriquilla',
                'slug_subdominio' => 'juriquilla',
                'titulo_hero' => 'Vive e Invierte en Juriquilla',
                'subtitulo_hero' => 'Residencias y departamentos seleccionados en las zonas de mayor plusvalía.',
                'whatsapp_guardia' => '524421311509',
                'activa' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],   
            [
                'nombre' => 'Zibatá',
                'slug_subdominio' => 'zibata',
                'titulo_hero' => 'Oportunidades Únicas en Zibatá',
                'subtitulo_hero' => 'Casas con vista al campo de golf y amenidades premium.',
                'whatsapp_guardia' => '524421311509',
                'activa' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];
        DB::table('zona_comercials')->insert($zonas);
    }
}