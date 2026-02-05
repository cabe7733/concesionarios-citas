<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Propietario extends Model
{
    use HasFactory;

    protected $table = 'propietarios';

    protected $fillable = [
        'tipo_documento',
        'numero_documento',
        'nombres',
        'apellidos',
        'celular',
        'email',
    ];

    /**
     * Relación: Un propietario tiene muchos vehículos
     */
    public function vehiculos(): HasMany
    {
        return $this->hasMany(Vehiculo::class);
    }

    /**
     * Obtener nombre completo
     */
    public function getNombreCompletoAttribute(): string
    {
        return "{$this->nombres} {$this->apellidos}";
    }

    /**
     * Scope para buscar por documento
     */
    public function scopePorDocumento($query, string $numeroDocumento)
    {
        return $query->where('numero_documento', $numeroDocumento);
    }

    /**
     * Scope para buscar por email
     */
    public function scopePorEmail($query, string $email)
    {
        return $query->where('email', $email);
    }

    /**
     * Obtener todas las citas del propietario a través de sus vehículos
     */
    public function citas()
    {
        return Cita::whereIn('vehiculo_id', $this->vehiculos()->pluck('id'));
    }
}
