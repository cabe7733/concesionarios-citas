<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PuestoTrabajo extends Model
{
    use HasFactory;

    protected $table = 'puestos_trabajo';

    protected $fillable = [
        'taller_id',
        'tecnico_id',
        'numero_puesto',
        'area_especialidad',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    /**
     * Relación: Un puesto pertenece a un taller
     */
    public function taller(): BelongsTo
    {
        return $this->belongsTo(Taller::class);
    }

    /**
     * Relación: Un puesto puede tener un técnico asignado
     */
    public function tecnico(): BelongsTo
    {
        return $this->belongsTo(Tecnico::class);
    }

    /**
     * Relación: Un puesto tiene muchas citas
     */
    public function citas(): HasMany
    {
        return $this->hasMany(Cita::class);
    }

    /**
     * Scope para obtener solo puestos activos
     */
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    /**
     * Verificar si el puesto tiene técnico asignado
     */
    public function tieneTecnicoAsignado(): bool
    {
        return !is_null($this->tecnico_id);
    }

    /**
     * Obtener citas programadas del puesto
     */
    public function citasProgramadas(): HasMany
    {
        return $this->citas()
            ->whereIn('estado', ['programada', 'confirmada']);
    }

    /**
     * Verificar disponibilidad en una fecha y hora específica
     */
    public function estaDisponible(string $fecha, string $horaInicio, string $horaFin): bool
    {
        return !$this->citas()
            ->where('fecha', $fecha)
            ->whereIn('estado', ['programada', 'confirmada'])
            ->where(function ($query) use ($horaInicio, $horaFin) {
                // Verificar solapamiento de horarios
                $query->where(function ($q) use ($horaInicio, $horaFin) {
                    // Caso 1: La nueva cita inicia durante una cita existente
                    $q->where('hora_inicio', '<=', $horaInicio)
                      ->where('hora_fin', '>', $horaInicio);
                })->orWhere(function ($q) use ($horaInicio, $horaFin) {
                    // Caso 2: La nueva cita termina durante una cita existente
                    $q->where('hora_inicio', '<', $horaFin)
                      ->where('hora_fin', '>=', $horaFin);
                })->orWhere(function ($q) use ($horaInicio, $horaFin) {
                    // Caso 3: La nueva cita envuelve completamente una cita existente
                    $q->where('hora_inicio', '>=', $horaInicio)
                      ->where('hora_fin', '<=', $horaFin);
                });
            })
            ->exists();
    }
}
