<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('zona_comercials', function (Blueprint $table) {
            $table->id();
            $table->string('nombre'); // Norte, Sur, Este, Oeste, Corregidora, Juriquilla...
            $table->string('slug_subdominio')->unique(); // Ej. norte, sur, corregidora
            $table->string('titulo_hero')->nullable();
            $table->text('subtitulo_hero')->nullable();
            $table->string('whatsapp_guardia')->default('524421311509');
            $table->json('configuracion_json')->nullable(); // Banners, rangos presupuesto, textos
            $table->boolean('activa')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('zona_comercials');
    }
};
