<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Fermentacao extends Model
{
    use HasFactory;

    protected $table = 'fermentacoes';

    protected $fillable = [
        'farinha_id',
        'data_inicio',
        'hidratacao_percentual',
        'temperatura_ambiente',
        'tempo_fermentacao_horas',
        'foto_path',
        'observacoes',
    ];

    protected function casts(): array
    {
        return [
            'data_inicio' => 'datetime',
            'hidratacao_percentual' => 'decimal:1',
            'temperatura_ambiente' => 'decimal:1',
            'tempo_fermentacao_horas' => 'decimal:1',
        ];
    }

    public function padeiro(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function farinha(): BelongsTo
    {
        return $this->belongsTo(Farinha::class);
    }

    public function avaliacoes(): HasMany
    {
        return $this->hasMany(AvaliacaoSensorial::class);
    }

    /** URL pública da foto da fornada (ou null). */
    public function fotoUrl(): ?string
    {
        return $this->foto_path ? Storage::disk('public')->url($this->foto_path) : null;
    }

    /**
     * Filtro da listagem: por nome do padeiro / farinha e por período.
     */
    public function scopeBusca(Builder $query, ?string $termo, ?string $de = null, ?string $ate = null): Builder
    {
        return $query
            ->when(filled($termo), function (Builder $q) use ($termo) {
                $q->where(function (Builder $q) use ($termo) {
                    $q->whereHas('padeiro', fn (Builder $u) => $u->where('name', 'like', "%{$termo}%"))
                        ->orWhereHas('farinha', fn (Builder $f) => $f->where('nome', 'like', "%{$termo}%"));
                });
            })
            ->when(filled($de), fn (Builder $q) => $q->whereDate('data_inicio', '>=', $de))
            ->when(filled($ate), fn (Builder $q) => $q->whereDate('data_inicio', '<=', $ate));
    }
}
