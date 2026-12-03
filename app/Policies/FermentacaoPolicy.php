<?php

namespace App\Policies;

use App\Models\Fermentacao;
use App\Models\User;

/**
 * Padeiro só edita/exclui as próprias fornadas; admin tem acesso amplo.
 */
class FermentacaoPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Fermentacao $fermentacao): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Fermentacao $fermentacao): bool
    {
        return $user->isAdmin() || (int) $fermentacao->user_id === (int) $user->id;
    }

    public function delete(User $user, Fermentacao $fermentacao): bool
    {
        return $user->isAdmin() || (int) $fermentacao->user_id === (int) $user->id;
    }

    /** Ninguém avalia a própria fornada, e cada um avalia só uma vez. */
    public function avaliar(User $user, Fermentacao $fermentacao): bool
    {
        return (int) $fermentacao->user_id !== (int) $user->id
            && ! $fermentacao->avaliacoes()->where('user_id', $user->id)->exists();
    }
}
