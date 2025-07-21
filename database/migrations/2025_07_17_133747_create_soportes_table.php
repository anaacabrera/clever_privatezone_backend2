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
        Schema::create('soportes', function (Blueprint $table) {
            $table->id();
            $table->date('createdAtDate');
            $table->time('createdAtTime');
            $table->boolean('estado')->default(true);
            $table->string('asunto', 255);
            $table->text('descripcion');
            $table->string('email', 255);
            $table->boolean('pendingRespuesta')->default(true);
            $table->string('archivo', 255)->nullable();
            $table->unsignedBigInteger('usuario_id');
            $table->unsignedBigInteger('valoracion_id')->nullable();
            $table->unsignedBigInteger('aplicacion_id');
            $table->foreign('usuario_id')->references('id')->on('usuarios');
            $table->foreign('aplicacion_id')->references('id')->on('aplicaciones');
            $table->foreign('valoracion_id')->references('id')->on('valoraciones');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('soportes');
    }
};