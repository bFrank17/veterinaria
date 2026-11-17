<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Consulta extends Model
{
    use HasFactory;

    protected $fillable = [
        'cita_id',
        'mascota_id',
        'veterinario_id',
        'sintomas',
        'diagnostico',
        'tratamiento',
        'peso',
        'temperatura',
    ];

    protected function casts(): array
    {
        return [
            'peso' => 'decimal:2',
            'temperatura' => 'decimal:1',
        ];
    }

    public function cita(): BelongsTo
    {
        return $this->belongsTo(Cita::class);
    }

    public function mascota(): BelongsTo
    {
        return $this->belongsTo(Mascota::class);
    }

    public function veterinario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'veterinario_id');
    }

    public function recetas(): HasMany
    {
        return $this->hasMany(Receta::class);
    }

    /**
     * Consultas atendidas por un veterinario, de la más reciente a la más antigua.
     */
    public static function listarDelVeterinario(int $veterinarioId)
    {
        return static::where('veterinario_id', $veterinarioId)
            ->with(['mascota.propietario'])
            ->withCount('recetas')
            ->latest()
            ->get();
    }
}
