<?php

namespace App\Http\Controllers;

use App\Models\Fermentacao;
use App\Services\EstatisticasPadaria;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    // O Laravel resolve e injeta EstatisticasPadaria automaticamente
    public function __construct(private EstatisticasPadaria $estatisticas) {}

    public function __invoke(Request $request): View
    {
        $user = $request->user();

        return view('dashboard', [
            'resumo' => $this->estatisticas->resumo($user),
            'ranking' => $this->estatisticas->rankingFarinhas(),
            'ultimas' => Fermentacao::with(['padeiro', 'farinha'])
                ->withAvg('avaliacoes as media_sabor', 'nota_sabor')
                ->latest('data_inicio')
                ->limit(5)
                ->get(),
        ]);
    }
}
