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
        Schema::create('landing_leads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('zona_comercial_id')->nullable()->constrained('zona_comercials')->nullOnDelete();
            $table->foreignId('inmueble_cartera_id')->nullable()->constrained('inmueble_carteras')->nullOnDelete();
            $table->string('nombre');
            $table->string('telefono');
            $table->string('operacion')->nullable();
            $table->string('tipo_inmueble')->nullable();
            $table->string('presupuesto')->nullable();
            $table->string('origen_url')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('landing_leads');
    }
};
