<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

#[Fillable(['name', 'last_name', 'email', 'phone', 'type', 'password'])]
#[Hidden(['password', 'remember_token'])]

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function client(): HasOne
    {
        return $this->hasOne(Client::class);
    }

    public function agent(): HasOne
    {
        return $this->hasOne(Agent::class);
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        $initials = Str::initials($this->name, true);

        return Str::length($initials) > 1
            ? Str::substr($initials, 0, 1).Str::substr($initials, -1)
            : $initials;
    }

    public function roles(): string
    {
        return $this->type === 'client'
            ? 'client'
            : $this->agent->role;
    }

    /*
     * Comprueba si el usuario es parte de la dirección
     */
    public function isManager(): bool
    {
        return $this->agent?->role === 'management';
    }

    /*
  * Funcion que determina quien puede ver las casas exclusivas
 */
    // app/Models/User.php
    public function canSeeExclusives(): bool
    {
        return $this->type === 'agent' || $this->client?->is_premium;
    }

}
