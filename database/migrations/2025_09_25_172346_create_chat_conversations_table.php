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
        Schema::create('chat_conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('usuarios')->onDelete('cascade');
            $table->text('question');
            $table->longText('answer');
            $table->json('relevant_documents')->nullable();
            $table->integer('tokens_used')->nullable();
            $table->decimal('confidence', 3, 2)->nullable();
            $table->integer('response_time_ms')->nullable();
            $table->integer('user_satisfaction')->nullable();
            $table->timestamps();
            
            // Índices
            $table->index(['user_id', 'created_at']);
            $table->index('confidence');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chat_conversations');
    }
};
