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
        Schema::create('expedientes', function (Blueprint $table) {
            $table->id();
            $table->string('folio')->unique(); // Ej. EXP-2026-0001
            $table->foreignId('tipo_tramite_id')->constrained('tipo_tramites');
            $table->foreignId('asesor_id')->constrained('users');
            $table->enum('estatus', [
                'EN_INTEGRACION',
                'EN_REVISION_ADMIN',
                'CON_OBSERVACIONES',
                'VALIDADO_PARA_CONTRATO',
                'CONTRATO_GENERADO',
                'CERRADO'
            ])->default('EN_INTEGRACION');
            $table->json('datos_cliente_json')->nullable();
            $table->json('datos_inmueble_json')->nullable();
            $table->decimal('monto_operacion', 14, 2)->default(0);
            $table->unsignedTinyInteger('porcentaje_avance')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expedientes');
    }
};
