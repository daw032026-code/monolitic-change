<?php

namespace App\Policies;

use App\Models\Peticione;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PeticionePolicy
{
    // El admin puede hacerlo todo
    public function before(User $user, string $ability)
    {
        if ($user->role_id == 2) {
            return true;
        }
        return null;
    }

    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Peticione $peticione): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    // Solo el creador puede editar
    public function update(User $user, Peticione $peticione): Response
    {
        return $peticione->user_id == $user->id
            ? Response::allow()
            : Response::deny('Solo puedes editar tus peticiones');
    }

    // Solo el creador puede borrar
    public function delete(User $user, Peticione $peticione): Response
    {
        return $peticione->user_id == $user->id
            ? Response::allow()
            : Response::deny('Solo puedes borrar tus peticiones');
    }
}
