<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tecnico extends Model
{
    use HasFactory;

    protected $fillable = [
        'tipo_documento',
        'numero_documento',
        'nombres',
        'apellidos',
        'especialidad',
        'celular',
        'email',
        'disponible',
    ];

    protected $casts = [
        'disponible' => 'boolean',
    ];

    /**
     * Relación: Un técnico puede estar asignado a muchos puestos (históricamente)
     */
    public function puestosTrabajo(): HasMany
    {
        return $this->hasMany(PuestoTrabajo::class);
    }

    /**
     * Obtener el puesto actual del técnico (si tiene)
     */
    public function puestoActual()
    {
        return $this->puestosTrabajo()
            ->where('activo', true)
            ->latest()
            ->first();
    }

    /**
     * Scope para obtener solo técnicos disponibles
     */
    public function scopeDisponibles($query)
    {
        return $query->where('disponible', true);
    }

    /**
     * Obtener nombre completo
     */
    public function getNombreCompletoAttribute(): string
    {
        return "{$this->nombres} {$this->apellidos}";
    }

    /**
     * Scope para filtrar por especialidad
     */
    public function scopeConEspecialidad($query, string $especialidad)
    {
        return $query->where('especialidad', $especialidad);
    }
}
