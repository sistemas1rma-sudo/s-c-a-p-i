<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('expedientes', function (Blueprint $table) {
            // Datos del cliente
            if (!Schema::hasColumn('expedientes', 'cliente_nombre')) {
                $table->string('cliente_nombre')->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'tipo_identificacion')) {
                $table->string('tipo_identificacion')->default('INE');
            }
            if (!Schema::hasColumn('expedientes', 'numero_identificacion')) {
                $table->string('numero_identificacion')->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'cliente_telefono')) {
                $table->string('cliente_telefono', 30)->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'telefono_fijo')) {
                $table->string('telefono_fijo', 30)->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'cliente_email')) {
                $table->string('cliente_email')->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'estado_civil')) {
                $table->string('estado_civil')->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'nombre_conyuge')) {
                $table->string('nombre_conyuge')->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'cliente_direccion')) {
                $table->string('cliente_direccion', 500)->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'domicilio_notificaciones')) {
                $table->string('domicilio_notificaciones', 500)->nullable();
            }

            // Datos del inmueble y operación
            if (!Schema::hasColumn('expedientes', 'tipo_operacion')) {
                $table->string('tipo_operacion')->default('exclusiva_venta');
            }
            if (!Schema::hasColumn('expedientes', 'folio_crm')) {
                $table->string('folio_crm', 50)->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'inmueble_titulo')) {
                $table->string('inmueble_titulo')->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'inmueble_direccion')) {
                $table->string('inmueble_direccion', 500)->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'tipo_inmueble')) {
                $table->string('tipo_inmueble')->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'numero_escritura')) {
                $table->string('numero_escritura')->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'fecha_escritura')) {
                $table->date('fecha_escritura')->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'notario_nombre')) {
                $table->string('notario_nombre')->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'numero_notaria')) {
                $table->string('numero_notaria', 50)->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'ciudad_notaria')) {
                $table->string('ciudad_notaria', 100)->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'partida_rpp')) {
                $table->string('partida_rpp', 150)->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'clave_catastral')) {
                $table->string('clave_catastral', 100)->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'superficie_terreno')) {
                $table->decimal('superficie_terreno', 10, 2)->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'superficie_construccion')) {
                $table->decimal('superficie_construccion', 10, 2)->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'precio_inmueble')) {
                $table->decimal('precio_inmueble', 15, 2)->default(0);
            }
            if (!Schema::hasColumn('expedientes', 'precio_minimo')) {
                $table->decimal('precio_minimo', 15, 2)->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'monto_apartado')) {
                $table->decimal('monto_apartado', 15, 2)->nullable();
            }

            // Características adicionales y servicios
            if (!Schema::hasColumn('expedientes', 'antiguedad')) {
                $table->string('antiguedad', 100)->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'constructora')) {
                $table->string('constructora', 150)->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'prototipo')) {
                $table->string('prototipo', 150)->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'costo_mantenimiento')) {
                $table->decimal('costo_mantenimiento', 12, 2)->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'tiene_gravamen')) {
                $table->boolean('tiene_gravamen')->default(false);
            }
            if (!Schema::hasColumn('expedientes', 'monto_gravamen')) {
                $table->decimal('monto_gravamen', 15, 2)->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'institucion_gravamen')) {
                $table->string('institucion_gravamen', 150)->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'regimen_condominal')) {
                $table->boolean('regimen_condominal')->default(false);
            }
            if (!Schema::hasColumn('expedientes', 'proveedor_internet')) {
                $table->string('proveedor_internet', 150)->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'servicio_agua')) {
                $table->string('servicio_agua', 150)->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'servicio_gas')) {
                $table->string('servicio_gas', 150)->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'con_muebles')) {
                $table->boolean('con_muebles')->default(false);
            }
            if (!Schema::hasColumn('expedientes', 'llaves_entregadas')) {
                $table->string('llaves_entregadas')->nullable();
            }

            // Datos bancarios y comisión
            if (!Schema::hasColumn('expedientes', 'banco_titular')) {
                $table->string('banco_titular')->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'banco_institucion')) {
                $table->string('banco_institucion', 150)->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'banco_cuenta')) {
                $table->string('banco_cuenta', 50)->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'banco_tarjeta')) {
                $table->string('banco_tarjeta', 50)->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'banco_clabe')) {
                $table->string('banco_clabe', 18)->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'porcentaje_comision')) {
                $table->decimal('porcentaje_comision', 5, 2)->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'clausulas_especificas')) {
                $table->text('clausulas_especificas')->nullable();
            }
        });
    }

    public function down(): void
    {
        //
    }
};