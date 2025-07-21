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
        Schema::create('activaciones', function (Blueprint $table) {
            $table->id();
            $table->date('createdAtDate');
            $table->time('createdAtTime');
            $table->string('idInstalacion', 50);
            $table->text('descripcion')->nullable();
            $table->string('activacionKey', 255)->nullable();
            $table->string('desactivacionKey', 255)->nullable();
            $table->text('comentario')->nullable();
            $table->boolean('estado')->default(true);
            $table->unsignedBigInteger('aplicacion_id')->nullable();
            $table->unsignedBigInteger('usuario_id');
            $table->foreign('aplicacion_id')->references('id')->on('aplicaciones');
            $table->foreign('usuario_id')->references('id')->on('usuarios');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activaciones');
    }
};