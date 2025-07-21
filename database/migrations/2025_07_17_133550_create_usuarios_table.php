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
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id();
            $table->string('userName')->unique();
            $table->string('email')->unique();
            $table->string('passwd');
            $table->string('nombre');
            $table->string('apellido');
            $table->string('CIF', 50)->unique()->nullable();
            $table->string('paisCompany', 100)->nullable();
            $table->string('telefono', 50)->nullable();
            $table->string('direccion')->nullable();
            $table->string('localidad', 100)->nullable();
            $table->string('provincia')->nullable();
            $table->string('CP')->nullable();
            $table->boolean('activo')->default(true);
            $table->string('cta_contable', 50)->nullable();
            $table->date('createdAtDate');
            $table->time('createdAtTime');
            $table->unsignedBigInteger('rol_id')->nullable();
            $table->foreign('rol_id')->references('id')->on('roles');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};