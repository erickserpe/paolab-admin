<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fermentacoes', function (Blueprint $table) {
            $table->id();
            // Se o padeiro for removido, as fermentações dele vão junto
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // Uma farinha usada em fermentações NÃO pode ser apagada (integridade)
            $table->foreignId('farinha_id')->constrained('farinhas')->restrictOnDelete();
            $table->dateTime('data_inicio');
            $table->decimal('hidratacao_percentual', 5, 1);
            $table->decimal('temperatura_ambiente', 4, 1);
            $table->decimal('tempo_fermentacao_horas', 5, 1);
            $table->string('foto_path')->nullable();
            $table->text('observacoes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fermentacoes');
    }
};
