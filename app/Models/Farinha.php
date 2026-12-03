<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Farinha extends Model
{
    use HasFactory;

    public const TIPOS = ['Trigo branca', 'Trigo integral', 'Centeio', 'Espelta', 'Semolina', 'Outra'];

    protected $fillable = ['nome', 'tipo', 'teor_proteina', 'observacoes'];

    protected function casts(): array
    {
        return ['teor_proteina' => 'decimal:1'];
    }

    public function fermentacoes(): HasMany
    {
        return $this->hasMany(Fermentacao::class);
    }

    /** Busca por nome ou tipo (lógica isolada no Model). */
    public function scopeBusca(Builder $query, ?string $termo): Builder
    {
        if (blank($termo)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($termo) {
            $q->where('nome', 'like', "%{$termo}%")
                ->orWhere('tipo', 'like', "%{$termo}%");
        });
    }
}
