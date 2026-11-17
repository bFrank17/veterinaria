<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $rol
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'email', 'rol', 'password'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail, PasskeyUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, PasskeyAuthenticatable, TwoFactorAuthenticatable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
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

    /**
     * Verifica si el usuario tiene el rol indicado.
     */
    public function tieneRol(string $rol): bool
    {
        return $this->rol === $rol;
    }

    public function esAdministrador(): bool
    {
        return $this->rol === 'administrador';
    }

    public function esVeterinario(): bool
    {
        return $this->rol === 'veterinario';
    }

    public function esPropietario(): bool
    {
        return $this->rol === 'propietario';
    }

    /**
     * Mascotas del propietario.
     */
    public function mascotas(): HasMany
    {
        return $this->hasMany(Mascota::class, 'user_id');
    }

    /**
     * Citas del propietario (a través de sus mascotas).
     */
    public function citas(): HasManyThrough
    {
        return $this->hasManyThrough(Cita::class, Mascota::class, 'user_id', 'mascota_id');
    }

    public function citasAsignadas(): HasMany
    {
        return $this->hasMany(Cita::class, 'veterinario_id');
    }

    /**
     * Solo usuarios con rol veterinario.
     */
    public function scopeVeterinarios(Builder $query): Builder
    {
        return $query->where('rol', 'veterinario')->orderBy('name');
    }
}
