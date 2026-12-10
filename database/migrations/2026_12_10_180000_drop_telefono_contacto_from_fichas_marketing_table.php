<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Las fichas ya no capturan teléfono: usan los dos números fijos de RMA
 * (config/rma.php → telefono_whatsapp 442 551 5347 y telefono_oficina 442 598 3528).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('fichas_marketing', 'telefono_contacto')) {
            Schema::table('fichas_marketing', function (Blueprint $table) {
                $table->dropColumn('telefono_contacto');
            });
        }
    }

    public function down(): void
    {
        Schema::table('fichas_marketing', function (Blueprint $table) {
            $table->string('telefono_contacto', 30)->nullable()->after('incluye_mantenimiento');
        });
    }
};
