<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Campos que pide el nuevo formato de Ficha Técnica (Zibatá Iolita II):
 * prototipo, materiales, descripción en párrafos, perfil del arrendatario
 * y costo de mantenimiento. Mascotas y penalización pasan a texto libre
 * (p. ej. "Sí (1 mediana)", "2 meses").
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fichas_marketing', function (Blueprint $table) {
            $table->string('prototipo')->nullable()->after('construccion_m2');
            $table->string('materiales')->nullable()->after('prototipo');
            $table->text('descripcion')->nullable()->after('cupo_maximo');
            $table->string('acepta_ninos')->nullable()->after('acepta_mascotas');
            $table->string('perfil_profesional')->nullable()->after('acepta_ninos');
            $table->string('costo_mantenimiento', 60)->nullable()->after('incluye_mantenimiento');
        });

        Schema::table('fichas_marketing', function (Blueprint $table) {
            $table->string('acepta_mascotas')->nullable()->default(null)->change();
            $table->string('penalizacion_anticipada')->nullable()->default(null)->change();
        });
    }

    public function down(): void
    {
        Schema::table('fichas_marketing', function (Blueprint $table) {
            $table->dropColumn(['prototipo', 'materiales', 'descripcion', 'acepta_ninos', 'perfil_profesional', 'costo_mantenimiento']);
        });
    }
};
