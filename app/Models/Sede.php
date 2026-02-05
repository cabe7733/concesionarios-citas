<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sede extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'direccion',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    /**
     * Relación: Una sede tiene muchos talleres
     */
    public function talleres(): HasMany
    {
        return $this->hasMany(Taller::class);
    }

    /**
     * Scope para obtener solo sedes activas
     */
    public function scopeActivas($query)
    {
        return $query->where('activo', true);
    }

    /**
     * Obtener talleres activos de la sede
     */
    public function talleresActivos(): HasMany
    {
        return $this->talleres()->where('activo', true);
    }
}
