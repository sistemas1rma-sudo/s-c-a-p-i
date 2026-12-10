<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Landing pages de propiedades (antes "RMA Landing Studio" en Netlify + Supabase).
 * Se publican en /p/{slug} y pueden crearse a partir de una ficha propia de Marketing.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('landings', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->boolean('publicada')->default(false);
            $table->timestamp('publicada_en')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('ficha_marketing_id')->nullable()->constrained('fichas_marketing')->nullOnDelete();

            $table->string('nombre');
            $table->string('titulo');
            $table->string('modelo')->nullable();
            $table->string('ubicacion');
            $table->string('zona')->nullable();
            $table->decimal('renta', 14, 2)->nullable();
            $table->decimal('venta', 14, 2)->nullable();
            $table->string('nota_precio')->nullable();
            $table->text('descripcion');
            $table->json('caracteristicas')->nullable();
            $table->json('amenidades')->nullable();

            $table->json('fotos')->nullable();
            $table->string('pdf_tecnica')->nullable();
            $table->string('pdf_global')->nullable();

            $table->string('video', 20)->nullable();
            $table->string('whatsapp', 20);
            $table->string('mapa_url', 500)->nullable();
            $table->string('pixel', 30)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('landings');
    }
};
