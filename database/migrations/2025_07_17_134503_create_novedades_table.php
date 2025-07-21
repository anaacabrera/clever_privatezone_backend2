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
        Schema::create('novedades', function (Blueprint $table) {
            $table->id();
            $table->date('createdAtDate');
            $table->time('createdAtTime');
            $table->string('titulo', 255);
            $table->boolean('destacada')->default(false);
            $table->boolean('notificar')->default(false);
            $table->text('descripcion');
            $table->unsignedBigInteger('aplicacion_id');
            $table->foreign('aplicacion_id')->references('id')->on('aplicaciones');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('novedades');
    }
};