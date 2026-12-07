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
        Schema::create('inmueble_carteras', function (Blueprint $table) {
            $table->id();
            $table->foreignId('zona_comercial_id')->constrained('zona_comercials');
            $table->foreignId('asesor_id')->nullable()->constrained('users');
            $table->string('titulo');
            $table->string('slug')->unique();
            $table->enum('operacion', ['Venta', 'Renta']);
            $table->string('tipo_propiedad'); // Casa, Departamento, Terreno, Local, Nave
            $table->decimal('precio', 14, 2);
            $table->json('ficha_tecnica_json')->nullable(); // m2 terreno, construccion, recamaras, banos, amenidades
            $table->json('galeria_webp_json')->nullable(); // Rutas optimizadas en .webp
            $table->enum('estatus_disponibilidad', ['Disponible', 'Apartada', 'Vendida_Rentada'])->default('Disponible');
            $table->boolean('publicado_landing')->default(true);
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inmueble_carteras');
    }
};
