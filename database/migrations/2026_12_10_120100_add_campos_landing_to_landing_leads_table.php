<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Los prospectos de las landing pages se guardan en la tabla existente landing_leads
 * (la misma que cuenta el Tablero), con los datos que pide el formulario público.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('landing_leads', function (Blueprint $table) {
            $table->foreignId('landing_id')->nullable()->after('id')->constrained('landings')->nullOnDelete();
            $table->string('landing_slug', 80)->nullable()->after('landing_id');
            $table->string('apellidos')->nullable()->after('nombre');
            $table->string('email')->nullable()->after('telefono');
            $table->boolean('consentimiento')->default(false)->after('email');
            $table->string('ip', 45)->nullable();
            $table->string('user_agent')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('landing_leads', function (Blueprint $table) {
            $table->dropConstrainedForeignId('landing_id');
            $table->dropColumn(['landing_slug', 'apellidos', 'email', 'consentimiento', 'ip', 'user_agent']);
        });
    }
};
