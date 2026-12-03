<?php

namespace App\Http\Controllers;

use App\Http\Requests\FarinhaRequest;
use App\Models\Farinha;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class FarinhaController extends Controller
{
    public function index(Request $request): View
    {
        $farinhas = Farinha::busca($request->query('busca'))
            ->withCount('fermentacoes')
            ->orderBy('nome')
            ->paginate(10)
            ->withQueryString();

        return view('farinhas.index', compact('farinhas'));
    }

    public function create(): View
    {
        Gate::authorize('create', Farinha::class);

        return view('farinhas.create', ['farinha' => new Farinha]);
    }

    public function store(FarinhaRequest $request): RedirectResponse
    {
        $farinha = Farinha::create($request->validated());

        return redirect()->route('farinhas.index')
            ->with('sucesso', "Farinha \"{$farinha->nome}\" cadastrada.");
    }

    public function edit(Farinha $farinha): View
    {
        Gate::authorize('update', $farinha);

        return view('farinhas.edit', compact('farinha'));
    }

    public function update(FarinhaRequest $request, Farinha $farinha): RedirectResponse
    {
        $farinha->update($request->validated());

        return redirect()->route('farinhas.index')
            ->with('sucesso', "Farinha \"{$farinha->nome}\" atualizada.");
    }

    public function destroy(Farinha $farinha): RedirectResponse
    {
        Gate::authorize('delete', $farinha);

        // Integridade: não apagar farinha que já foi usada em fornadas
        if ($farinha->fermentacoes()->exists()) {
            return back()->with('erro', "A farinha \"{$farinha->nome}\" está em uso em fermentações e não pode ser excluída.");
        }

        $farinha->delete();

        return redirect()->route('farinhas.index')
            ->with('sucesso', "Farinha \"{$farinha->nome}\" excluída.");
    }
}
