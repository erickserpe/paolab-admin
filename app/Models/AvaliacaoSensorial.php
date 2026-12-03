<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AvaliacaoSensorial extends Model
{
    use HasFactory;

    protected $table = 'avaliacoes_sensoriais';

    protected $fillable = ['nota_sabor', 'nota_textura', 'nota_aroma', 'comentario'];

    public function fermentacao(): BelongsTo
    {
        return $this->belongsTo(Fermentacao::class);
    }

    public function autor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** Média das três notas (1 a 5). */
    public function media(): float
    {
        return round(($this->nota_sabor + $this->nota_textura + $this->nota_aroma) / 3, 1);
    }
}
