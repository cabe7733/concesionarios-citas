<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Taller extends Model
{
    use HasFactory;

    protected $table = 'talleres';

    protected $fillable = [
        'sede_id',
        'nombre',
        'direccion',
        'centro_costo',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    /**
     * Relación: Un taller pertenece a una sede
     */
    public function sede(): BelongsTo
    {
        return $this->belongsTo(Sede::class);
    }

    /**
     * Relación: Un taller tiene muchos puestos de trabajo
     */
    public function puestosTrabajo(): HasMany
    {
        return $this->hasMany(PuestoTrabajo::class);
    }

    /**
     * Scope para obtener solo talleres activos
     */
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    /**
     * Obtener puestos activos del taller
     */
    public function puestosActivos(): HasMany
    {
        return $this->puestosTrabajo()->where('activo', true);
    }

    /**
     * Validar formato del centro de costo
     */
    public static function validarCentroCosto(string $centroCosto): bool
    {
        return preg_match('/^[0-9]{3}$/', $centroCosto) === 1;
    }
}
