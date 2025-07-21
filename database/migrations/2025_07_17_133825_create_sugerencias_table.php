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
        Schema::create('sugerencias', function (Blueprint $table) {
            $table->id();
            $table->date('createdAtDate');
            $table->time('createdAtTime');
            $table->boolean('isSolved')->default(false);
            $table->text('descripcion')->nullable();
            $table->text('comentario')->nullable();
            $table->string('archivo', 255)->nullable();
            $table->unsignedBigInteger('usuario_id');
            $table->unsignedBigInteger('aplicacion_id');
            $table->foreign('usuario_id')->references('id')->on('usuarios');
            $table->foreign('aplicacion_id')->references('id')->on('aplicaciones');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sugerencias');
    }
};