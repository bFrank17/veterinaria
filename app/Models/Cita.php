<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cita extends Model
{
    use HasFactory;

    public const TIPOS = ['Consulta', 'Control', 'Vacunación', 'Desparasitación', 'Cirugía'];

    protected $fillable = [
        'mascota_id',
        'veterinario_id',
        'fecha',
        'hora',
        'tipo',
        'motivo',
        'estado',
    ];

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
        ];
    }

    public function mascota(): BelongsTo
    {
        return $this->belongsTo(Mascota::class);
    }

    public function veterinario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'veterinario_id');
    }

    /**
     * Citas cuyas mascotas pertenecen al propietario indicado.
     */
    public function scopeDelPropietario(Builder $query, int $userId): Builder
    {
        return $query->whereHas('mascota', fn (Builder $q) => $q->where('user_id', $userId));
    }

    /**
     * Listado de citas del propietario (más recientes primero).
     */
    public static function listarDelPropietario(int $userId, ?string $estado = null)
    {
        return static::delPropietario($userId)
            ->with(['mascota', 'veterinario'])
            ->when($estado, fn (Builder $q) => $q->where('estado', $estado))
            ->orderByDesc('fecha')
            ->orderByDesc('hora')
            ->get();
    }

    /**
     * Próxima cita pendiente o confirmada del propietario.
     */
    public static function proximaDelPropietario(int $userId): ?self
    {
        return static::delPropietario($userId)
            ->with('mascota')
            ->whereIn('estado', ['pendiente', 'confirmada'])
            ->whereDate('fecha', '>=', today())
            ->orderBy('fecha')
            ->orderBy('hora')
            ->first();
    }

    /**
     * Verifica si el veterinario ya tiene una cita activa en esa fecha y hora.
     */
    public static function horarioOcupado(int $veterinarioId, string $fecha, string $hora): bool
    {
        return static::where('veterinario_id', $veterinarioId)
            ->whereDate('fecha', $fecha)
            ->where('hora', 'like', substr($hora, 0, 5).'%')
            ->where('estado', '!=', 'cancelada')
            ->exists();
    }

    public function horaCorta(): string
    {
        return substr((string) $this->hora, 0, 5);
    }

    public function sePuedeCancelar(): bool
    {
        return $this->estado === 'pendiente' || $this->estado === 'confirmada';
    }
}
