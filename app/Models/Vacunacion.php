<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vacunacion extends Model
{
    protected $table = 'vacunaciones';

    public const TIPOS = ['vacuna' => 'Vacuna', 'desparasitacion' => 'Desparasitación'];

    protected $fillable = [
        'mascota_id',
        'veterinario_id',
        'tipo',
        'producto',
        'fecha_aplicacion',
        'proxima_dosis',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'fecha_aplicacion' => 'date',
            'proxima_dosis' => 'date',
            'recordatorio_enviado_at' => 'datetime',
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
     * Dosis que vencen dentro de los próximos días y aún no tienen recordatorio enviado.
     */
    public function scopePendientesDeRecordatorio(Builder $query, int $dias = 3): Builder
    {
        return $query->whereNull('recordatorio_enviado_at')
            ->whereNotNull('proxima_dosis')
            ->whereDate('proxima_dosis', '>=', today())
            ->whereDate('proxima_dosis', '<=', today()->addDays($dias));
    }

    public function nombreTipo(): string
    {
        return self::TIPOS[$this->tipo] ?? $this->tipo;
    }

    public function marcarRecordatorioEnviado(): void
    {
        $this->forceFill(['recordatorio_enviado_at' => now()])->save();
    }
}
