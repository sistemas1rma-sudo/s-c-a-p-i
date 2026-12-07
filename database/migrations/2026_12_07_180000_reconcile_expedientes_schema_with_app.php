<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Alinea el esquema con lo que usa la aplicación (modelos, controladores y vistas):
 *
 *  - expedientes: el código usa `user_id` como dueño (asesor); la migración original creó `asesor_id`
 *    NOT NULL y `tipo_tramite_id` NOT NULL, que el formulario nunca envía.
 *  - expediente_documentos: el código usa `nombre_documento` y `estatus`; la migración original creó
 *    `estatus_revision` y exigía `plantilla_requisito_id`, `ruta_archivo`, `nombre_original` y `peso_kb`
 *    al crear el checklist (cuando todavía no hay archivo).
 *
 * Es idempotente: revisa cada columna antes de tocarla, así funciona tanto en una base nueva
 * como en una base existente que ya fue parcheada a mano.
 */
return new class extends Migration
{
    public function up(): void
    {
        // ---------- expedientes ----------
        if (!Schema::hasColumn('expedientes', 'user_id')) {
            Schema::table('expedientes', function (Blueprint $table) {
                $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
            });

            if (Schema::hasColumn('expedientes', 'asesor_id')) {
                DB::table('expedientes')->whereNull('user_id')->update(['user_id' => DB::raw('asesor_id')]);
            }
        }

        Schema::table('expedientes', function (Blueprint $table) {
            foreach (['asesor_id', 'tipo_tramite_id'] as $col) {
                if (Schema::hasColumn('expedientes', $col)) {
                    $table->unsignedBigInteger($col)->nullable()->change();
                }
            }
            if (Schema::hasColumn('expedientes', 'folio')) {
                $table->string('folio')->nullable()->change();
            }
            if (!Schema::hasColumn('expedientes', 'porcentaje_avance')) {
                $table->unsignedTinyInteger('porcentaje_avance')->default(0);
            }
        });

        // Registros creados con el estatus inválido 'borrador' pasan al estatus inicial real
        if (Schema::hasColumn('expedientes', 'estatus')) {
            DB::table('expedientes')
                ->whereIn('estatus', ['borrador', ''])
                ->orWhereNull('estatus')
                ->update(['estatus' => 'EN_INTEGRACION']);
        }

        // ---------- expediente_documentos ----------
        Schema::table('expediente_documentos', function (Blueprint $table) {
            if (!Schema::hasColumn('expediente_documentos', 'nombre_documento')) {
                $table->string('nombre_documento')->nullable()->after('expediente_id');
            }
            if (!Schema::hasColumn('expediente_documentos', 'estatus')) {
                $table->string('estatus', 20)->default('pendiente');
            }
        });

        Schema::table('expediente_documentos', function (Blueprint $table) {
            if (Schema::hasColumn('expediente_documentos', 'plantilla_requisito_id')) {
                $table->unsignedBigInteger('plantilla_requisito_id')->nullable()->change();
            }
            foreach (['ruta_archivo', 'nombre_original'] as $col) {
                if (Schema::hasColumn('expediente_documentos', $col)) {
                    $table->string($col)->nullable()->change();
                }
            }
            if (Schema::hasColumn('expediente_documentos', 'peso_kb')) {
                $table->integer('peso_kb')->nullable()->change();
            }
        });

        // Conservar dictámenes previos si existían en la columna antigua
        if (Schema::hasColumn('expediente_documentos', 'estatus_revision')) {
            DB::table('expediente_documentos')
                ->where('estatus', 'pendiente')
                ->whereIn('estatus_revision', ['aprobado', 'rechazado'])
                ->update(['estatus' => DB::raw('estatus_revision')]);
        }
    }

    public function down(): void
    {
        // Migración de reconciliación: no se revierte para no perder datos.
    }
};
