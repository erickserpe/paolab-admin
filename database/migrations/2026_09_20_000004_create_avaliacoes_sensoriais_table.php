<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('avaliacoes_sensoriais', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fermentacao_id')->constrained('fermentacoes')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('nota_sabor');
            $table->unsignedTinyInteger('nota_textura');
            $table->unsignedTinyInteger('nota_aroma');
            $table->text('comentario')->nullable();
            $table->timestamps();

            // Cada usuário avalia uma mesma fornada apenas uma vez
            $table->unique(['fermentacao_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('avaliacoes_sensoriais');
    }
};
