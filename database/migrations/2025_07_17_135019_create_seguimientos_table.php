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
        Schema::create('seguimientos', function (Blueprint $table) {
            $table->id();
            $table->date('createdAtDate');
            $table->time('createdAtTime');
            $table->text('comentario')->nullable();
            $table->string('archivo', 255)->nullable();
            $table->unsignedBigInteger('soporte_id');
            $table->unsignedBigInteger('usuario_id');
            $table->foreign('soporte_id')->references('id')->on('soportes')->onDelete('cascade');
            $table->foreign('usuario_id')->references('id')->on('usuarios')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seguimientos');
    }
};