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
        Schema::create('plantilla_requisitos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tipo_tramite_id')->constrained('tipo_tramites')->onDelete('cascade');
            $table->string('nombre_documento'); // Ej. INE vigente, Comprobante domicilio, Escritura
            $table->boolean('es_obligatorio')->default(true);
            $table->string('extensiones_permitidas')->default('pdf,jpg,jpeg,png');
            $table->integer('peso_maximo_kb')->default(5120); // 5 MB por defecto
            $table->integer('orden')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plantilla_requisitos');
    }
};
