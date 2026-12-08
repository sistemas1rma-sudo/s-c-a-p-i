<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fichas de Marketing independientes.
 *
 * Marketing captura aquí propiedades para generar la Ficha Global y la Ficha Técnica
 * sin depender de los expedientes de Asesores / Administración. No hay ninguna llave
 * foránea hacia `expedientes`: los datos viven totalmente aparte.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fichas_marketing', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();

            // 01 · Datos generales
            $table->string('nombre');
            $table->string('operacion', 20)->default('Renta');
            $table->string('tipo_inmueble', 40)->default('Departamento');
            $table->decimal('precio', 14, 2);
            $table->string('zona')->nullable();
            $table->string('domicilio')->nullable();
            $table->string('url_google_maps', 500)->nullable();
            $table->string('incluye_mantenimiento', 20)->default('Por confirmar');
            $table->string('telefono_contacto', 30)->nullable();
            $table->string('url_video', 500)->nullable();
            $table->string('url_fotos', 500)->nullable();
            $table->string('url_descripcion', 500)->nullable();

            // 02 · Características
            $table->unsignedSmallInteger('recamaras')->nullable();
            $table->string('banos', 10)->nullable();
            $table->unsignedSmallInteger('estacionamientos')->nullable();
            $table->unsignedSmallInteger('plantas')->nullable();
            $table->decimal('terreno_m2', 10, 2)->nullable();
            $table->decimal('construccion_m2', 10, 2)->nullable();
            $table->string('condominio', 20)->default('Por confirmar');
            $table->string('amueblado', 20)->default('Por confirmar');
            $table->string('acepta_mascotas', 20)->default('Por confirmar');
            $table->unsignedSmallInteger('cupo_maximo')->nullable();
            $table->text('caracteristicas')->nullable();
            $table->text('amenidades')->nullable();

            // 03 · Contrato y servicios
            $table->string('uso_inmueble')->nullable();
            $table->string('vigencia_minima')->nullable();
            $table->string('aval_sin_poliza', 20)->default('Por confirmar');
            $table->string('penalizacion_anticipada', 20)->default('Por confirmar');
            $table->string('forma_pago')->nullable();
            $table->string('plazo_gracia')->nullable();
            $table->string('poliza_juridica')->nullable();
            $table->string('facturacion', 20)->default('Por confirmar');
            $table->string('internet')->nullable();
            $table->string('agua')->nullable();
            $table->string('gas')->nullable();
            $table->json('beneficios_ubicacion')->nullable();

            // Multimedia (rutas en el disco privado; la primera foto es la portada)
            $table->json('fotos')->nullable();
            $table->string('foto_mapa')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fichas_marketing');
    }
};
