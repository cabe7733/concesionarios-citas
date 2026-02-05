<?php

namespace App\Services;

use App\Models\Cita;
use App\Models\PuestoTrabajo;
use App\Models\Vehiculo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class CitaService
{
    /**
     * Crear una nueva cita
     */
    public function crearCita(array $datos): Cita
    {
        $this->validarDatosCita($datos);

        return DB::transaction(function () use ($datos) {
            // Calcular hora de fin si no se proporciona
            if (!isset($datos['hora_fin'])) {
                $datos['hora_fin'] = Cita::calcularHoraFin(
                    $datos['hora_inicio'],
                    $datos['duracion_minutos']
                );
            }

            // Validar que el puesto existe y está activo
            $puesto = PuestoTrabajo::findOrFail($datos['puesto_trabajo_id']);
            if (!$puesto->activo) {
                throw ValidationException::withMessages([
                    'puesto_trabajo_id' => ['El puesto de trabajo no está activo.']
                ]);
            }

            // Validar que el vehículo existe
            $vehiculo = Vehiculo::findOrFail($datos['vehiculo_id']);

            // Validar horario laboral
            if (!Cita::estaDentroHorarioLaboral($datos['hora_inicio'], $datos['hora_fin'])) {
                throw ValidationException::withMessages([
                    'hora_inicio' => ['La cita debe estar dentro del horario laboral (8:00 AM - 6:00 PM).']
                ]);
            }

            // Validar fecha
            if (!Cita::validarFecha($datos['fecha'])) {
                throw ValidationException::withMessages([
                    'fecha' => ['La fecha no es válida. No se permiten fechas pasadas ni domingos.']
                ]);
            }

            // Validar que no haya solapamiento
            if (!Cita::validarNoSolapamiento(
                $datos['puesto_trabajo_id'],
                $datos['fecha'],
                $datos['hora_inicio'],
                $datos['hora_fin']
            )) {
                throw ValidationException::withMessages([
                    'hora_inicio' => ['Ya existe una cita en este horario para el puesto seleccionado.']
                ]);
            }

            // Crear la cita
            $cita = Cita::create($datos);

            return $cita->load(['puestoTrabajo.taller.sede', 'vehiculo.propietario']);
        });
    }

    /**
     * Actualizar una cita existente
     */
    public function actualizarCita(Cita $cita, array $datos): Cita
    {
        if (!$cita->puedeSerModificada()) {
            throw ValidationException::withMessages([
                'estado' => ['La cita no puede ser modificada en su estado actual.']
            ]);
        }

        $this->validarDatosCita($datos, $cita->id);

        return DB::transaction(function () use ($cita, $datos) {
            // Calcular hora de fin si se proporciona nueva duración
            if (isset($datos['duracion_minutos']) && !isset($datos['hora_fin'])) {
                $horaInicio = $datos['hora_inicio'] ?? $cita->hora_inicio;
                $datos['hora_fin'] = Cita::calcularHoraFin(
                    $horaInicio,
                    $datos['duracion_minutos']
                );
            }

            // Validar horario laboral si cambian las horas
            $horaInicio = $datos['hora_inicio'] ?? $cita->hora_inicio;
            $horaFin = $datos['hora_fin'] ?? $cita->hora_fin;

            if (!Cita::estaDentroHorarioLaboral($horaInicio, $horaFin)) {
                throw ValidationException::withMessages([
                    'hora_inicio' => ['La cita debe estar dentro del horario laboral (8:00 AM - 6:00 PM).']
                ]);
            }

            // Validar fecha si cambia
            $fecha = $datos['fecha'] ?? $cita->fecha->format('Y-m-d');
            if (!Cita::validarFecha($fecha)) {
                throw ValidationException::withMessages([
                    'fecha' => ['La fecha no es válida. No se permiten fechas pasadas ni domingos.']
                ]);
            }

            // Validar no solapamiento
            $puestoId = $datos['puesto_trabajo_id'] ?? $cita->puesto_trabajo_id;

            if (!Cita::validarNoSolapamiento(
                $puestoId,
                $fecha,
                $horaInicio,
                $horaFin,
                $cita->id
            )) {
                throw ValidationException::withMessages([
                    'hora_inicio' => ['Ya existe una cita en este horario para el puesto seleccionado.']
                ]);
            }

            $cita->update($datos);

            return $cita->fresh(['puestoTrabajo.taller.sede', 'vehiculo.propietario']);
        });
    }

    /**
     * Confirmar una cita
     */
    public function confirmarCita(Cita $cita): Cita
    {
        if (!$cita->confirmar()) {
            throw ValidationException::withMessages([
                'estado' => ['La cita no puede ser confirmada en su estado actual.']
            ]);
        }

        return $cita->fresh();
    }

    /**
     * Marcar cita como atendida
     */
    public function marcarAtendida(Cita $cita): Cita
    {
        if (!$cita->marcarAtendida()) {
            throw ValidationException::withMessages([
                'estado' => ['La cita no puede ser marcada como atendida en su estado actual.']
            ]);
        }

        return $cita->fresh();
    }

    /**
     * Cancelar una cita
     */
    public function cancelarCita(Cita $cita, string $motivo): Cita
    {
        if (!$cita->cancelar($motivo)) {
            throw ValidationException::withMessages([
                'estado' => ['La cita no puede ser cancelada en su estado actual.']
            ]);
        }

        return $cita->fresh();
    }

    /**
     * Obtener citas disponibles para un puesto en una fecha
     */
    public function obtenerHorariosDisponibles(int $puestoTrabajoId, string $fecha): array
    {
        $puesto = PuestoTrabajo::findOrFail($puestoTrabajoId);

        // Obtener todas las citas del día
        $citasDelDia = Cita::where('puesto_trabajo_id', $puestoTrabajoId)
            ->where('fecha', $fecha)
            ->activas()
            ->orderBy('hora_inicio')
            ->get(['hora_inicio', 'hora_fin']);

        $horariosDisponibles = [];
        $horaActual = Cita::HORA_APERTURA;
        $horaCierre = Cita::HORA_CIERRE;

        foreach ($citasDelDia as $cita) {
            if ($horaActual < $cita->hora_inicio) {
                $horariosDisponibles[] = [
                    'inicio' => $horaActual,
                    'fin' => $cita->hora_inicio,
                ];
            }
            $horaActual = max($horaActual, $cita->hora_fin);
        }

        // Agregar el último bloque disponible si hay
        if ($horaActual < $horaCierre) {
            $horariosDisponibles[] = [
                'inicio' => $horaActual,
                'fin' => $horaCierre,
            ];
        }

        return $horariosDisponibles;
    }

    /**
     * Validar datos de cita
     */
    private function validarDatosCita(array $datos, ?int $citaIdExcluir = null): void
    {
        $reglas = [
            'puesto_trabajo_id' => 'required|exists:puestos_trabajo,id',
            'vehiculo_id' => 'required|exists:vehiculos,id',
            'fecha' => 'required|date|after_or_equal:today',
            'hora_inicio' => 'required|date_format:H:i:s',
            'duracion_minutos' => 'required|integer|min:15|max:480',
            'observaciones' => 'nullable|string|max:1000',
        ];

        $mensajes = [
            'puesto_trabajo_id.required' => 'El puesto de trabajo es obligatorio.',
            'puesto_trabajo_id.exists' => 'El puesto de trabajo no existe.',
            'vehiculo_id.required' => 'El vehículo es obligatorio.',
            'vehiculo_id.exists' => 'El vehículo no existe.',
            'fecha.required' => 'La fecha es obligatoria.',
            'fecha.after_or_equal' => 'La fecha no puede ser anterior a hoy.',
            'hora_inicio.required' => 'La hora de inicio es obligatoria.',
            'hora_inicio.date_format' => 'El formato de hora debe ser HH:MM:SS.',
            'duracion_minutos.required' => 'La duración es obligatoria.',
            'duracion_minutos.min' => 'La duración mínima es de 15 minutos.',
            'duracion_minutos.max' => 'La duración máxima es de 8 horas.',
        ];

        $validator = Validator::make($datos, $reglas, $mensajes);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }
    }

    /**
     * Obtener reporte de citas por período
     */
    public function obtenerReporteCitas(string $fechaInicio, string $fechaFin, ?int $sedeId = null): array
    {
        $query = Cita::whereBetween('fecha', [$fechaInicio, $fechaFin])
            ->with(['puestoTrabajo.taller.sede', 'vehiculo.propietario']);

        if ($sedeId) {
            $query->whereHas('puestoTrabajo.taller', function ($q) use ($sedeId) {
                $q->where('sede_id', $sedeId);
            });
        }

        $citas = $query->get();

        return [
            'total_citas' => $citas->count(),
            'programadas' => $citas->where('estado', Cita::ESTADO_PROGRAMADA)->count(),
            'confirmadas' => $citas->where('estado', Cita::ESTADO_CONFIRMADA)->count(),
            'atendidas' => $citas->where('estado', Cita::ESTADO_ATENDIDA)->count(),
            'canceladas' => $citas->where('estado', Cita::ESTADO_CANCELADA)->count(),
            'citas' => $citas,
        ];
    }
}
