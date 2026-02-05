<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Http\Requests\StoreCitaRequest;
use App\Services\CitaService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class CitaController extends Controller
{
    protected CitaService $citaService;

    public function __construct(CitaService $citaService)
    {
        $this->citaService = $citaService;
    }

    /**
     * Display a listing of citas.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Cita::with(['puestoTrabajo.taller.sede', 'vehiculo.propietario']);

            // Filtros opcionales
            if ($request->has('estado')) {
                $query->where('estado', $request->estado);
            }

            if ($request->has('fecha')) {
                $query->where('fecha', $request->fecha);
            }

            if ($request->has('puesto_trabajo_id')) {
                $query->where('puesto_trabajo_id', $request->puesto_trabajo_id);
            }

            if ($request->has('vehiculo_id')) {
                $query->where('vehiculo_id', $request->vehiculo_id);
            }

            // Filtro por rango de fechas
            if ($request->has('fecha_inicio') && $request->has('fecha_fin')) {
                $query->whereBetween('fecha', [$request->fecha_inicio, $request->fecha_fin]);
            }

            // Ordenamiento
            $query->orderBy('fecha', 'asc')
                  ->orderBy('hora_inicio', 'asc');

            // Paginación
            $perPage = $request->get('per_page', 15);
            $citas = $query->paginate($perPage);

            return response()->json([
                'success' => true,
                'data' => $citas,
            ]);
        } catch (\Exception $e) {
            Log::error('Error al listar citas: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener las citas.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Store a newly created cita.
     */
    public function store(StoreCitaRequest $request): JsonResponse
    {
        try {
            $cita = $this->citaService->crearCita($request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Cita creada exitosamente.',
                'data' => $cita,
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error al crear cita: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al crear la cita.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified cita.
     */
    public function show(Cita $cita): JsonResponse
    {
        try {
            $cita->load(['puestoTrabajo.taller.sede', 'vehiculo.propietario']);

            return response()->json([
                'success' => true,
                'data' => $cita,
            ]);
        } catch (\Exception $e) {
            Log::error('Error al obtener cita: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener la cita.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update the specified cita.
     */
    public function update(StoreCitaRequest $request, Cita $cita): JsonResponse
    {
        try {
            $citaActualizada = $this->citaService->actualizarCita($cita, $request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Cita actualizada exitosamente.',
                'data' => $citaActualizada,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error al actualizar cita: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar la cita.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Confirmar una cita.
     */
    public function confirmar(Cita $cita): JsonResponse
    {
        try {
            $citaConfirmada = $this->citaService->confirmarCita($cita);

            return response()->json([
                'success' => true,
                'message' => 'Cita confirmada exitosamente.',
                'data' => $citaConfirmada,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error al confirmar cita: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al confirmar la cita.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Marcar cita como atendida.
     */
    public function marcarAtendida(Cita $cita): JsonResponse
    {
        try {
            $citaAtendida = $this->citaService->marcarAtendida($cita);

            return response()->json([
                'success' => true,
                'message' => 'Cita marcada como atendida exitosamente.',
                'data' => $citaAtendida,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error al marcar cita como atendida: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al marcar la cita como atendida.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Cancelar una cita.
     */
    public function cancelar(Request $request, Cita $cita): JsonResponse
    {
        try {
            $request->validate([
                'motivo_cancelacion' => 'required|string|max:500',
            ], [
                'motivo_cancelacion.required' => 'El motivo de cancelación es obligatorio.',
                'motivo_cancelacion.max' => 'El motivo no puede exceder 500 caracteres.',
            ]);

            $citaCancelada = $this->citaService->cancelarCita($cita, $request->motivo_cancelacion);

            return response()->json([
                'success' => true,
                'message' => 'Cita cancelada exitosamente.',
                'data' => $citaCancelada,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error al cancelar cita: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al cancelar la cita.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Obtener horarios disponibles para un puesto en una fecha.
     */
    public function horariosDisponibles(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'puesto_trabajo_id' => 'required|exists:puestos_trabajo,id',
                'fecha' => 'required|date|after_or_equal:today',
            ]);

            $horarios = $this->citaService->obtenerHorariosDisponibles(
                $request->puesto_trabajo_id,
                $request->fecha
            );

            return response()->json([
                'success' => true,
                'data' => $horarios,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error al obtener horarios disponibles: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener los horarios disponibles.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Obtener reporte de citas.
     */
    public function reporte(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'fecha_inicio' => 'required|date',
                'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
                'sede_id' => 'nullable|exists:sedes,id',
            ]);

            $reporte = $this->citaService->obtenerReporteCitas(
                $request->fecha_inicio,
                $request->fecha_fin,
                $request->sede_id
            );

            return response()->json([
                'success' => true,
                'data' => $reporte,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error al generar reporte: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al generar el reporte.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
