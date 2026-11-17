<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Medicamento extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'presentacion', 'stock'];

    public function recetas(): HasMany
    {
        return $this->hasMany(Receta::class);
    }

    public function nombreCompleto(): string
    {
        return $this->nombre.' - '.$this->presentacion;
    }

    public function estaEnUso(): bool
    {
        return $this->recetas()->exists();
    }
}
