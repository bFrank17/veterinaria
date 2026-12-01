<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mascota extends Model
{
    use HasFactory;

    public const ESPECIES = ['Perro', 'Gato', 'Ave', 'Conejo', 'Otro'];

    protected $fillable = [
        'user_id',
        'nombre',
        'especie',
        'raza',
        'sexo',
        'fecha_nacimiento',
        'peso',
    ];

    protected function casts(): array
    {
        return [
            'fecha_nacimiento' => 'date',
            'peso' => 'decimal:2',
        ];
    }

    /**
     * Propietario de la mascota.
     */
    public function propietario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Citas de la mascota.
     */
    public function citas(): HasMany
    {
        return $this->hasMany(Cita::class);
    }

    public function consultas(): HasMany
    {
        return $this->hasMany(Consulta::class);
    }

    public function vacunaciones(): HasMany
    {
        return $this->hasMany(Vacunacion::class);
    }

    /**
     * Próxima vacuna o desparasitación pendiente de la mascota.
     */
    public function proximaDosis(): ?Vacunacion
    {
        return $this->vacunaciones()
            ->whereDate('proxima_dosis', '>=', today())
            ->orderBy('proxima_dosis')
            ->first();
    }

    /**
     * Solo las mascotas del propietario indicado.
     */
    public function scopeDelPropietario(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Listado de mascotas de un propietario, ordenado por nombre.
     */
    public static function listarDelPropietario(int $userId)
    {
        return static::delPropietario($userId)
            ->withCount('citas')
            ->orderBy('nombre')
            ->get();
    }

    /**
     * Edad legible (ej. "3 años", "5 meses").
     */
    public function edad(): string
    {
        $diff = $this->fecha_nacimiento->diff(now());

        if ($diff->y > 0) {
            return $diff->y.' '.($diff->y === 1 ? 'año' : 'años');
        }

        if ($diff->m === 0) {
            return 'menos de 1 mes';
        }

        return $diff->m.' '.($diff->m === 1 ? 'mes' : 'meses');
    }

    public function perteneceA(User $usuario): bool
    {
        return $this->user_id === $usuario->id;
    }
}
