<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('novedades', function (Blueprint $table) {
            $table->date('fecha_novedad')->nullable()->after('descripcion');
        });

        // Actualizar registros existentes con el valor de createdAtDate
        DB::table('novedades')
            ->whereNotNull('createdAtDate')
            ->update([
                'fecha_novedad' => DB::raw('createdAtDate')
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('novedades', function (Blueprint $table) {
            $table->dropColumn('fecha_novedad');
        });
    }
};