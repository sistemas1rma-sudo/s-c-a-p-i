<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('expedientes', function (Blueprint $table) {
            $columnasViejas = [
                'folio',
                'tipo_tramite_id',
                'cliente_id',
                'inmueble_id',
                'user_id',
                'monto_operacion',
                'notas',
            ];

            foreach ($columnasViejas as $col) {
                if (Schema::hasColumn('expedientes', $col)) {
                    if (in_array($col, ['tipo_tramite_id', 'cliente_id', 'inmueble_id', 'user_id'])) {
                        $table->unsignedBigInteger($col)->nullable()->change();
                    } elseif ($col === 'monto_operacion') {
                        $table->decimal($col, 15, 2)->nullable()->change();
                    } else {
                        $table->string($col, 255)->nullable()->change();
                    }
                }
            }
        });
    }

    public function down(): void
    {
        //
    }
};