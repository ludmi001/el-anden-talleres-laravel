<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Taller extends Model
{
    use HasFactory;

    public const CATEGORIAS = ['Cuerdas', 'Voz', 'Percusión', 'Teclas', 'Ensamble'];

    protected $table = 'talleres';

    protected $fillable = ['docente_id', 'nombre', 'descripcion', 'categoria', 'dia_semana', 'hora_inicio', 'duracion_minutos', 'cupo', 'precio', 'fecha_inicio', 'foto_path'];

    protected $hidden = ['foto_path'];

    protected $casts = ['fecha_inicio' => 'date:Y-m-d', 'precio' => 'decimal:2', 'cupo' => 'integer', 'duracion_minutos' => 'integer'];

    public function fotoUrl(): ?string
    {
        return $this->foto_path ? route('publico.foto', $this) : null;
    }

    public function docente(): BelongsTo
    {
        return $this->belongsTo(Docente::class);
    }

    public function inscripciones(): HasMany
    {
        return $this->hasMany(Inscripcion::class);
    }

    public function cuposDisponibles(): int
    {
        return $this->cupo - ($this->inscripciones_count ?? $this->inscripciones()->count());
    }
}
