<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('expedientes', function (Blueprint $table) {
            if (!Schema::hasColumn('expedientes', 'habitaciones')) {
                $table->integer('habitaciones')->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'banos')) {
                $table->string('banos', 20)->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'estacionamientos')) {
                $table->integer('estacionamientos')->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'destacado_1')) {
                $table->string('destacado_1', 80)->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'destacado_2')) {
                $table->string('destacado_2', 80)->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'destacado_3')) {
                $table->string('destacado_3', 80)->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'descripcion_comercial')) {
                $table->text('descripcion_comercial')->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'acepta_mascotas')) {
                $table->string('acepta_mascotas', 80)->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'acepta_ninos')) {
                $table->string('acepta_ninos', 40)->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'url_google_maps')) {
                $table->string('url_google_maps', 500)->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'url_fotos_drive')) {
                $table->string('url_fotos_drive', 500)->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'url_recorrido_360')) {
                $table->string('url_recorrido_360', 500)->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'url_youtube')) {
                $table->string('url_youtube', 500)->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'url_ficha_tecnica')) {
                $table->string('url_ficha_tecnica', 500)->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'foto_portada')) {
                $table->string('foto_portada')->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'foto_interior_1')) {
                $table->string('foto_interior_1')->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'foto_interior_2')) {
                $table->string('foto_interior_2')->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'foto_interior_3')) {
                $table->string('foto_interior_3')->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'foto_mapa')) {
                $table->string('foto_mapa')->nullable();
            }
            if (!Schema::hasColumn('expedientes', 'beneficios_ubicacion_json')) {
                $table->json('beneficios_ubicacion_json')->nullable();
            }
        });
    }

    public function down(): void
    {
        //
    }
};