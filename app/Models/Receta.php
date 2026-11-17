<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Receta extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo',
        'consulta_id',
        'medicamento_id',
        'dosis',
        'frecuencia',
        'duracion_dias',
        'indicaciones',
    ];

    public function consulta(): BelongsTo
    {
        return $this->belongsTo(Consulta::class);
    }

    public function medicamento(): BelongsTo
    {
        return $this->belongsTo(Medicamento::class);
    }

    /**
     * Genera el siguiente código correlativo, por ejemplo REC-0007.
     */
    public static function siguienteCodigo(): string
    {
        $ultimo = static::max('id') ?? 0;

        return 'REC-'.str_pad($ultimo + 1, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Recetas emitidas por un veterinario.
     */
    public static function listarDelVeterinario(int $veterinarioId)
    {
        return static::whereHas('consulta', fn ($q) => $q->where('veterinario_id', $veterinarioId))
            ->with(['consulta.mascota', 'medicamento'])
            ->latest()
            ->get();
    }
}
