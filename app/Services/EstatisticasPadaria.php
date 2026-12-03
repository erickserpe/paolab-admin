<?php

namespace App\Services;

use App\Models\AvaliacaoSensorial;
use App\Models\Farinha;
use App\Models\Fermentacao;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Concentra os cálculos do dashboard. É injetado no controller
 * pelo container de serviços do Laravel (injeção de dependências).
 */
class EstatisticasPadaria
{
    /** Números gerais. Se for padeiro, os totais de fornadas são só dele. */
    public function resumo(User $user): array
    {
        $fermentacoes = Fermentacao::query()
            ->when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id));

        return [
            'fermentacoes' => (clone $fermentacoes)->count(),
            'hidratacao_media' => round((float) (clone $fermentacoes)->avg('hidratacao_percentual'), 1),
            'farinhas' => Farinha::count(),
            'avaliacoes' => AvaliacaoSensorial::count(),
            'padeiros' => User::where('role', User::ROLE_PADEIRO)->count(),
        ];
    }

    /**
     * Ranking das farinhas pela média das avaliações sensoriais
     * das fornadas feitas com cada uma.
     *
     * @return Collection<int, array{nome: string, media: float, total: int}>
     */
    public function rankingFarinhas(int $limite = 5): Collection
    {
        return AvaliacaoSensorial::query()
            ->join('fermentacoes', 'fermentacoes.id', '=', 'avaliacoes_sensoriais.fermentacao_id')
            ->join('farinhas', 'farinhas.id', '=', 'fermentacoes.farinha_id')
            ->groupBy('farinhas.id', 'farinhas.nome')
            ->selectRaw('farinhas.nome as nome')
            ->selectRaw('AVG((nota_sabor + nota_textura + nota_aroma) / 3.0) as media')
            ->selectRaw('COUNT(*) as total')
            ->orderByDesc('media')
            ->limit($limite)
            ->get()
            ->map(fn ($linha) => [
                'nome' => $linha->nome,
                'media' => round((float) $linha->media, 1),
                'total' => (int) $linha->total,
            ]);
    }

    /** Classifica a hidratação como o padeiro fala no dia a dia. */
    public static function classificarHidratacao(float $percentual): string
    {
        return match (true) {
            $percentual < 65 => 'massa firme',
            $percentual < 75 => 'massa média',
            default => 'alta hidratação',
        };
    }
}
