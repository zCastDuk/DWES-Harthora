<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
   public function viewAny(User $user) : bool
   {
        return $user->type === 'agent' ;
   }

    public function view(User $user, User $model) : bool
    {
        return $user->id === $model->id
            || $user->type === 'agent'
            || $model->type === 'agent';
    }

    //Solo si es su propio perfil, para todos los usuarios
    public function update(User $user, User $model) : bool
    {
        return $user->id === $model->id;
    }

    //Los agentes y dirección no pueden, solo los clientes; de premium a normal
    public function changeRole(User $user, User $model) : bool
    {
        return $user->id === $model->id && $user->type === 'client';
    }

    public function delete(User $user) : bool
    {
        return $user->isManager();
    }

    //Los agentes no se pueden borrar a si mismos, lo hace la dirección con su despido
    public function deleteReques(User $user, User $model) : bool
    {
        return $user->id === $model->id && $user->type === 'client';
    }
}
