<?php

namespace App\Policies;

use App\Models\AvaliacaoSensorial;
use App\Models\User;

class AvaliacaoSensorialPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function delete(User $user, AvaliacaoSensorial $avaliacao): bool
    {
        return $user->isAdmin() || (int) $avaliacao->user_id === (int) $user->id;
    }
}
