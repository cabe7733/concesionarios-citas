<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Cita extends Model
{
    use HasFactory;

    protected $fillable = [
        'puesto_trabajo_id',
        'vehiculo_id',
        'fecha',
        'hora_inicio',
        'hora_fin',
        'duracion_minutos',
        'estado',
        'observaciones',
        'motivo_cancelacion',
        'confirmada_at',
        'atendida_at',
        'cancelada_at',
    ];

    protected $casts = [
        'fecha' => 'date',
        'confirmada_at' => 'datetime',
        'atendida_at' => 'datetime',
        'cancelada_at' => 'datetime',
    ];

    // Constantes de estados
    const ESTADO_PROGRAMADA = 'programada';
    const ESTADO_CONFIRMADA = 'confirmada';
    const ESTADO_ATENDIDA = 'atendida';
    const ESTADO_CANCELADA = 'cancelada';

    // Horarios laborales (8:00 AM - 6:00 PM)
    const HORA_APERTURA = '08:00:00';
    const HORA_CIERRE = '18:00:00';

    /**
     * Relación: Una cita pertenece a un puesto de trabajo
     */
    public function puestoTrabajo(): BelongsTo
    {
        return $this->belongsTo(PuestoTrabajo::class);
    }

    /**
     * Relación: Una cita pertenece a un vehículo
     */
    public function vehiculo(): BelongsTo
    {
        return $this->belongsTo(Vehiculo::class);
    }

    /**
     * Scopes para filtrar por estado
     */
    public function scopeProgramadas($query)
    {
        return $query->where('estado', self::ESTADO_PROGRAMADA);
    }

    public function scopeConfirmadas($query)
    {
        return $query->where('estado', self::ESTADO_CONFIRMADA);
    }

    public function scopeAtendidas($query)
    {
        return $query->where('estado', self::ESTADO_ATENDIDA);
    }

    public function scopeCanceladas($query)
    {
        return $query->where('estado', self::ESTADO_CANCELADA);
    }

    /**
     * Scope para citas activas (programadas o confirmadas)
     */
    public function scopeActivas($query)
    {
        return $query->whereIn('estado', [self::ESTADO_PROGRAMADA, self::ESTADO_CONFIRMADA]);
    }

    /**
     * Scope para citas futuras
     */
    public function scopeFuturas($query)
    {
        return $query->where('fecha', '>=', now()->toDateString())
            ->activas();
    }

    /**
     * Scope para citas del día
     */
    public function scopeDelDia($query, $fecha = null)
    {
        $fecha = $fecha ?? now()->toDateString();
        return $query->where('fecha', $fecha);
    }

    /**
     * Confirmar cita
     */
    public function confirmar(): bool
    {
        if ($this->estado !== self::ESTADO_PROGRAMADA) {
            return false;
        }

        $this->estado = self::ESTADO_CONFIRMADA;
        $this->confirmada_at = now();
        return $this->save();
    }

    /**
     * Marcar cita como atendida
     */
    public function marcarAtendida(): bool
    {
        if (!in_array($this->estado, [self::ESTADO_PROGRAMADA, self::ESTADO_CONFIRMADA])) {
            return false;
        }

        $this->estado = self::ESTADO_ATENDIDA;
        $this->atendida_at = now();
        return $this->save();
    }

    /**
     * Cancelar cita
     */
    public function cancelar(string $motivo): bool
    {
        if ($this->estado === self::ESTADO_ATENDIDA) {
            return false;
        }

        $this->estado = self::ESTADO_CANCELADA;
        $this->motivo_cancelacion = $motivo;
        $this->cancelada_at = now();
        return $this->save();
    }

    /**
     * Verificar si la cita puede ser modificada
     */
    public function puedeSerModificada(): bool
    {
        return in_array($this->estado, [self::ESTADO_PROGRAMADA, self::ESTADO_CONFIRMADA]);
    }

    /**
     * Verificar si la cita está dentro del horario laboral
     */
    public static function estaDentroHorarioLaboral(string $horaInicio, string $horaFin): bool
    {
        return $horaInicio >= self::HORA_APERTURA &&
               $horaFin <= self::HORA_CIERRE &&
               $horaInicio < $horaFin;
    }

    /**
     * Calcular hora de fin basada en duración
     */
    public static function calcularHoraFin(string $horaInicio, int $duracionMinutos): string
    {
        $inicio = Carbon::parse($horaInicio);
        $fin = $inicio->copy()->addMinutes($duracionMinutos);
        return $fin->format('H:i:s');
    }

    /**
     * Validar que no hay solapamiento con otras citas
     */
    public static function validarNoSolapamiento(
        int $puestoTrabajoId,
        string $fecha,
        string $horaInicio,
        string $horaFin,
        ?int $citaIdExcluir = null
    ): bool {
        $query = self::where('puesto_trabajo_id', $puestoTrabajoId)
            ->where('fecha', $fecha)
            ->whereIn('estado', [self::ESTADO_PROGRAMADA, self::ESTADO_CONFIRMADA])
            ->where(function ($query) use ($horaInicio, $horaFin) {
                $query->where(function ($q) use ($horaInicio, $horaFin) {
                    // La nueva cita inicia durante una existente
                    $q->where('hora_inicio', '<=', $horaInicio)
                      ->where('hora_fin', '>', $horaInicio);
                })->orWhere(function ($q) use ($horaInicio, $horaFin) {
                    // La nueva cita termina durante una existente
                    $q->where('hora_inicio', '<', $horaFin)
                      ->where('hora_fin', '>=', $horaFin);
                })->orWhere(function ($q) use ($horaInicio, $horaFin) {
                    // La nueva cita envuelve una existente
                    $q->where('hora_inicio', '>=', $horaInicio)
                      ->where('hora_fin', '<=', $horaFin);
                });
            });

        if ($citaIdExcluir) {
            $query->where('id', '!=', $citaIdExcluir);
        }

        return !$query->exists();
    }

    /**
     * Obtener información completa de la cita
     */
    public function getInformacionCompletaAttribute(): array
    {
        return [
            'id' => $this->id,
            'fecha' => $this->fecha->format('Y-m-d'),
            'hora_inicio' => $this->hora_inicio,
            'hora_fin' => $this->hora_fin,
            'duracion_minutos' => $this->duracion_minutos,
            'estado' => $this->estado,
            'vehiculo' => $this->vehiculo->descripcion_completa ?? null,
            'propietario' => $this->vehiculo->propietario->nombre_completo ?? null,
            'puesto' => $this->puestoTrabajo->numero_puesto ?? null,
            'taller' => $this->puestoTrabajo->taller->nombre ?? null,
        ];
    }

    /**
     * Validar que la fecha es válida (no es pasada y no es domingo)
     */
    public static function validarFecha(string $fecha): bool
    {
        $fechaCita = Carbon::parse($fecha);

        // No permitir fechas pasadas
        if ($fechaCita->isPast() && !$fechaCita->isToday()) {
            return false;
        }

        // No permitir domingos (día 0)
        if ($fechaCita->dayOfWeek === 0) {
            return false;
        }

        return true;
    }
}
