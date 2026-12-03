<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', User::class);

        $usuarios = User::withCount(['fermentacoes', 'avaliacoes'])
            ->orderBy('name')
            ->paginate(15);

        return view('usuarios.index', compact('usuarios'));
    }

    /** Promove padeiro a admin ou rebaixa admin a padeiro. */
    public function alternarPapel(User $usuario): RedirectResponse
    {
        Gate::authorize('update', $usuario);

        $usuario->update([
            'role' => $usuario->isAdmin() ? User::ROLE_PADEIRO : User::ROLE_ADMIN,
        ]);

        return back()->with('sucesso', "{$usuario->name} agora é {$usuario->role}.");
    }

    public function destroy(User $usuario): RedirectResponse
    {
        Gate::authorize('delete', $usuario);

        $usuario->delete();

        return back()->with('sucesso', "Usuário {$usuario->name} removido.");
    }
}
