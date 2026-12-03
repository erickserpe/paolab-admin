<?php

namespace App\Http\Controllers;

use App\Http\Requests\FermentacaoRequest;
use App\Models\Farinha;
use App\Models\Fermentacao;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class FermentacaoController extends Controller
{
    public function index(Request $request): View
    {
        $fermentacoes = Fermentacao::with(['padeiro', 'farinha'])
            ->withCount('avaliacoes')
            ->busca($request->query('busca'), $request->query('de'), $request->query('ate'))
            ->latest('data_inicio')
            ->paginate(10)
            ->withQueryString();

        return view('fermentacoes.index', compact('fermentacoes'));
    }

    public function create(): View
    {
        return view('fermentacoes.create', [
            'fermentacao' => new Fermentacao(['data_inicio' => now()]),
            'farinhas' => Farinha::orderBy('nome')->get(),
        ]);
    }

    public function store(FermentacaoRequest $request): RedirectResponse
    {
        $dados = $request->safe()->except('foto');

        if ($request->hasFile('foto')) {
            // Salva em storage/app/public/fermentacoes (link público via storage:link)
            $dados['foto_path'] = $request->file('foto')->store('fermentacoes', 'public');
        }

        $fermentacao = $request->user()->fermentacoes()->create($dados);

        return redirect()->route('fermentacoes.show', $fermentacao)
            ->with('sucesso', 'Fornada registrada!');
    }

    public function show(Fermentacao $fermentacao): View
    {
        $fermentacao->load(['padeiro', 'farinha', 'avaliacoes.autor']);

        return view('fermentacoes.show', compact('fermentacao'));
    }

    public function edit(Fermentacao $fermentacao): View
    {
        Gate::authorize('update', $fermentacao);

        return view('fermentacoes.edit', [
            'fermentacao' => $fermentacao,
            'farinhas' => Farinha::orderBy('nome')->get(),
        ]);
    }

    public function update(FermentacaoRequest $request, Fermentacao $fermentacao): RedirectResponse
    {
        $dados = $request->safe()->except('foto');

        if ($request->hasFile('foto')) {
            // Troca a foto e remove o arquivo antigo do disco
            if ($fermentacao->foto_path) {
                Storage::disk('public')->delete($fermentacao->foto_path);
            }
            $dados['foto_path'] = $request->file('foto')->store('fermentacoes', 'public');
        }

        $fermentacao->update($dados);

        return redirect()->route('fermentacoes.show', $fermentacao)
            ->with('sucesso', 'Fornada atualizada.');
    }

    public function destroy(Fermentacao $fermentacao): RedirectResponse
    {
        Gate::authorize('delete', $fermentacao);

        if ($fermentacao->foto_path) {
            Storage::disk('public')->delete($fermentacao->foto_path);
        }

        $fermentacao->delete();

        return redirect()->route('fermentacoes.index')
            ->with('sucesso', 'Fornada excluída.');
    }

    public function destroyFoto(Fermentacao $fermentacao): RedirectResponse
    {
        Gate::authorize('update', $fermentacao);

        if ($fermentacao->foto_path) {
            Storage::disk('public')->delete($fermentacao->foto_path);
            $fermentacao->update(['foto_path' => null]);
        }

        return back()->with('sucesso', 'Foto removida.');
    }
}
