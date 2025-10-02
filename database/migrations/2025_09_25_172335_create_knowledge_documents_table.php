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
        Schema::create('knowledge_documents', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category')->nullable();
            $table->string('subcategory')->nullable();
            $table->string('software')->nullable();
            $table->longText('content');
            $table->text('keywords')->nullable();
            $table->integer('file_size');
            $table->integer('pages_count')->nullable();
            $table->string('language', 10)->default('es');
            $table->timestamp('processed_at')->nullable();
             $table->json('embedding')->nullable();
            $table->timestamps();
           
            
            // Índices para búsqueda rápida
            $table->index(['category', 'software']);
            $table->fullText(['title', 'content', 'keywords']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('knowledge_documents');
    }
};
