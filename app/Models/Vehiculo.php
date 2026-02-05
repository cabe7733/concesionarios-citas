<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehiculo extends Model
{
    use HasFactory;

    protected $fillable = [
        'propietario_id',
        'placa',
        'marca',
        'linea_estilo',
        'modelo_año',
    ];

    protected $casts = [
        'modelo_año' => 'integer',
    ];

    /**
     * Relación: Un vehículo pertenece a un propietario
     */
    public function propietario(): BelongsTo
    {
        return $this->belongsTo(Propietario::class);
    }

    /**
     * Relación: Un vehículo tiene muchas citas
     */
    public function citas(): HasMany
    {
        return $this->hasMany(Cita::class);
    }

    /**
     * Scope para buscar por placa
     */
    public function scopePorPlaca($query, string $placa)
    {
        return $query->where('placa', strtoupper($placa));
    }

    /**
     * Obtener descripción completa del vehículo
     */
    public function getDescripcionCompletaAttribute(): string
    {
        return "{$this->marca} {$this->linea_estilo} ({$this->modelo_año}) - {$this->placa}";
    }

    /**
     * Obtener citas pendientes
     */
    public function citasPendientes(): HasMany
    {
        return $this->citas()
            ->whereIn('estado', ['programada', 'confirmada'])
            ->where('fecha', '>=', now()->toDateString());
    }

    /**
     * Obtener historial de citas
     */
    public function historialCitas(): HasMany
    {
        return $this->citas()
            ->orderBy('fecha', 'desc')
            ->orderBy('hora_inicio', 'desc');
    }

    /**
     * Mutador para convertir placa a mayúsculas
     */
    public function setPlacaAttribute($value)
    {
        $this->attributes['placa'] = strtoupper($value);
    }
}
