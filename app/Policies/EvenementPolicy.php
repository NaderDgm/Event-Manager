<?php

namespace App\Policies;

use App\Models\Evenement;
use App\Models\User;

class EvenementPolicy
{
    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Evenement $evenement): bool
    {
        return $user->id === $evenement->createur_id || $user->isAdmin();
    }

    public function delete(User $user, Evenement $evenement): bool
    {
        return $user->id === $evenement->createur_id || $user->isAdmin();
    }

    public function view(User $user, Evenement $evenement): bool
    {
        return $user->id === $evenement->createur_id || $user->isAdmin();
    }
}
