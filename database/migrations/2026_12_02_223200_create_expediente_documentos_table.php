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
        Schema::create('expediente_documentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expediente_id')->constrained('expedientes')->onDelete('cascade');
            $table->foreignId('plantilla_requisito_id')->constrained('plantilla_requisitos');
            $table->string('ruta_archivo'); // Guardado en storage/app/private
            $table->string('nombre_original');
            $table->integer('peso_kb');
            $table->enum('estatus_revision', ['pendiente', 'aprobado', 'rechazado'])->default('pendiente');
            $table->text('observacion_admin')->nullable();
            $table->foreignId('revisado_por')->nullable()->constrained('users');
            $table->timestamp('fecha_revision')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expediente_documentos');
    }
};
