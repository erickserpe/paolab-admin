<?php

namespace App\Policies;

use App\Models\Farinha;
use App\Models\User;

/**
 * Farinhas são um cadastro de referência: todos consultam, só o admin altera.
 */
class FarinhaPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Farinha $farinha): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Farinha $farinha): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Farinha $farinha): bool
    {
        return $user->isAdmin();
    }
}
