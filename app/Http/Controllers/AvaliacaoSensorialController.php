<?php

namespace App\Http\Controllers;

use App\Http\Requests\AvaliacaoSensorialRequest;
use App\Models\AvaliacaoSensorial;
use App\Models\Fermentacao;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AvaliacaoSensorialController extends Controller
{
    public function index(): View
    {
        $avaliacoes = AvaliacaoSensorial::with(['autor', 'fermentacao.farinha', 'fermentacao.padeiro'])
            ->latest()
            ->paginate(15);

        return view('avaliacoes.index', compact('avaliacoes'));
    }

    public function store(AvaliacaoSensorialRequest $request, Fermentacao $fermentacao): RedirectResponse
    {
        $avaliacao = $fermentacao->avaliacoes()->make($request->validated());
        $avaliacao->autor()->associate($request->user());
        $avaliacao->save();

        return redirect()->route('fermentacoes.show', $fermentacao)
            ->with('sucesso', 'Avaliação registrada. Média: '.$avaliacao->media());
    }

    public function destroy(AvaliacaoSensorial $avaliacao): RedirectResponse
    {
        Gate::authorize('delete', $avaliacao);

        $avaliacao->delete();

        return back()->with('sucesso', 'Avaliação removida.');
    }
}
