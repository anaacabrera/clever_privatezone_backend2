<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('document_chunks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('knowledge_document_id')
                  ->nullable()
                  ->constrained('knowledge_documents')
                  ->nullOnDelete();
            $table->string('chunk_id')->unique();
            $table->text('text');
            $table->json('embedding')->nullable(); // embeddings locales
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('document_chunks');
    }
};
