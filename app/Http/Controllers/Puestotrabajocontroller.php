<?php

namespace App\Http\Controllers;

use App\Models\PuestoTrabajo;
use App\Models\Tecnico;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PuestoTrabajoController extends Controller
{
    /**
     * Display a listing of puestos de trabajo.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = PuestoTrabajo::with(['taller.sede', 'tecnico']);

            // Filtro por taller
            if ($request->has('taller_id')) {
                $query->where('taller_id', $request->taller_id);
            }

            // Filtro por sede (a través de taller)
            if ($request->has('sede_id')) {
                $query->whereHas('taller', function ($q) use ($request) {
                    $q->where('sede_id', $request->sede_id);
                });
            }

            // Filtro por estado activo
            if ($request->has('activo')) {
                $query->where('activo', $request->boolean('activo'));
            }

            // Filtro por área/especialidad
            if ($request->has('area_especialidad')) {
                $query->where('area_especialidad', 'like', '%' . $request->area_especialidad . '%');
            }

            // Filtro por disponibilidad de técnico
            if ($request->has('con_tecnico')) {
                if ($request->boolean('con_tecnico')) {
                    $query->whereNotNull('tecnico_id');
                } else {
                    $query->whereNull('tecnico_id');
                }
            }

            $puestos = $query->get();

            // Agregar información de disponibilidad
            $puestosConInfo = $puestos->map(function ($puesto) {
                return [
                    'id' => $puesto->id,
                    'taller_id' => $puesto->taller_id,
                    'tecnico_id' => $puesto->tecnico_id,
                    'numero_puesto' => $puesto->numero_puesto,
                    'area_especialidad' => $puesto->area_especialidad,
                    'activo' => $puesto->activo,
                    'created_at' => $puesto->created_at,
                    'updated_at' => $puesto->updated_at,
                    'taller' => $puesto->taller,
                    'tecnico' => $puesto->tecnico,
                    'tiene_tecnico' => $puesto->tieneTecnicoAsignado(),
                    'citas_pendientes' => $puesto->citasProgramadas()->count(),
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $puestosConInfo,
            ]);
        } catch (\Exception $e) {
            Log::error('Error al listar puestos de trabajo: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener los puestos de trabajo.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Store a newly created puesto de trabajo.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'taller_id' => 'required|exists:talleres,id',
                'tecnico_id' => 'nullable|exists:tecnicos,id',
                'numero_puesto' => 'required|string|max:20',
                'area_especialidad' => 'required|string|max:100',
                'activo' => 'boolean',
            ], [
                'taller_id.required' => 'El taller es obligatorio.',
                'taller_id.exists' => 'El taller seleccionado no existe.',
                'tecnico_id.exists' => 'El técnico seleccionado no existe.',
                'numero_puesto.required' => 'El número de puesto es obligatorio.',
                'numero_puesto.max' => 'El número de puesto no puede exceder 20 caracteres.',
                'area_especialidad.required' => 'El área de especialidad es obligatoria.',
                'area_especialidad.max' => 'El área de especialidad no puede exceder 100 caracteres.',
            ]);

            // Validar que el número de puesto sea único dentro del taller
            $existePuesto = PuestoTrabajo::where('taller_id', $validated['taller_id'])
                ->where('numero_puesto', $validated['numero_puesto'])
                ->exists();

            if ($existePuesto) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error de validación.',
                    'errors' => [
                        'numero_puesto' => ['Ya existe un puesto con este número en el taller seleccionado.']
                    ],
                ], 422);
            }

            // Si se asigna técnico, verificar que esté disponible
            if (!empty($validated['tecnico_id'])) {
                $tecnico = Tecnico::find($validated['tecnico_id']);
                if (!$tecnico->disponible) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Error de validación.',
                        'errors' => [
                            'tecnico_id' => ['El técnico seleccionado no está disponible.']
                        ],
                    ], 422);
                }
            }

            $puesto = PuestoTrabajo::create($validated);
            $puesto->load(['taller.sede', 'tecnico']);

            return response()->json([
                'success' => true,
                'message' => 'Puesto de trabajo creado exitosamente.',
                'data' => $puesto,
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error al crear puesto de trabajo: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al crear el puesto de trabajo.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified puesto de trabajo.
     */
    public function show(PuestoTrabajo $puestoTrabajo): JsonResponse
    {
        try {
            $puestoTrabajo->load([
                'taller.sede',
                'tecnico',
                'citas' => function ($query) {
                    $query->with('vehiculo.propietario')
                          ->orderBy('fecha', 'desc')
                          ->orderBy('hora_inicio', 'desc')
                          ->limit(10);
                }
            ]);

            // Estadísticas del puesto
            $estadisticas = [
                'citas_totales' => $puestoTrabajo->citas()->count(),
                'citas_programadas' => $puestoTrabajo->citas()->where('estado', 'programada')->count(),
                'citas_confirmadas' => $puestoTrabajo->citas()->where('estado', 'confirmada')->count(),
                'citas_atendidas' => $puestoTrabajo->citas()->where('estado', 'atendida')->count(),
                'citas_canceladas' => $puestoTrabajo->citas()->where('estado', 'cancelada')->count(),
                'citas_futuras' => $puestoTrabajo->citasProgramadas()->count(),
            ];

            return response()->json([
                'success' => true,
                'data' => [
                    'puesto' => $puestoTrabajo,
                    'estadisticas' => $estadisticas,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Error al obtener puesto de trabajo: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener el puesto de trabajo.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update the specified puesto de trabajo.
     */
    public function update(Request $request, PuestoTrabajo $puestoTrabajo): JsonResponse
    {
        try {
            $validated = $request->validate([
                'taller_id' => 'sometimes|exists:talleres,id',
                'tecnico_id' => 'nullable|exists:tecnicos,id',
                'numero_puesto' => [
                    'sometimes',
                    'string',
                    'max:20',
                ],
                'area_especialidad' => 'sometimes|string|max:100',
                'activo' => 'boolean',
            ]);

            // Validar unicidad del número de puesto si se está cambiando
            if (isset($validated['numero_puesto']) || isset($validated['taller_id'])) {
                $tallerId = $validated['taller_id'] ?? $puestoTrabajo->taller_id;
                $numeroPuesto = $validated['numero_puesto'] ?? $puestoTrabajo->numero_puesto;

                $existePuesto = PuestoTrabajo::where('taller_id', $tallerId)
                    ->where('numero_puesto', $numeroPuesto)
                    ->where('id', '!=', $puestoTrabajo->id)
                    ->exists();

                if ($existePuesto) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Error de validación.',
                        'errors' => [
                            'numero_puesto' => ['Ya existe un puesto con este número en el taller seleccionado.']
                        ],
                    ], 422);
                }
            }

            // Si se asigna técnico, verificar que esté disponible
            if (isset($validated['tecnico_id']) && !is_null($validated['tecnico_id'])) {
                $tecnico = Tecnico::find($validated['tecnico_id']);
                if (!$tecnico->disponible) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Error de validación.',
                        'errors' => [
                            'tecnico_id' => ['El técnico seleccionado no está disponible.']
                        ],
                    ], 422);
                }
            }

            $puestoTrabajo->update($validated);
            $puestoTrabajo->load(['taller.sede', 'tecnico']);

            return response()->json([
                'success' => true,
                'message' => 'Puesto de trabajo actualizado exitosamente.',
                'data' => $puestoTrabajo,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error al actualizar puesto de trabajo: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar el puesto de trabajo.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove the specified puesto de trabajo (soft delete - marcar como inactivo).
     */
    public function destroy(PuestoTrabajo $puestoTrabajo): JsonResponse
    {
        try {
            // Verificar si tiene citas futuras
            $citasFuturas = $puestoTrabajo->citasProgramadas()->count();

            if ($citasFuturas > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se puede desactivar el puesto porque tiene citas programadas o confirmadas.',
                    'data' => [
                        'citas_futuras' => $citasFuturas,
                    ],
                ], 422);
            }

            $puestoTrabajo->update(['activo' => false]);

            return response()->json([
                'success' => true,
                'message' => 'Puesto de trabajo desactivado exitosamente.',
            ]);
        } catch (\Exception $e) {
            Log::error('Error al desactivar puesto de trabajo: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al desactivar el puesto de trabajo.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Asignar técnico a un puesto de trabajo.
     */
    public function asignarTecnico(Request $request, PuestoTrabajo $puestoTrabajo): JsonResponse
    {
        try {
            $validated = $request->validate([
                'tecnico_id' => 'required|exists:tecnicos,id',
            ], [
                'tecnico_id.required' => 'El técnico es obligatorio.',
                'tecnico_id.exists' => 'El técnico seleccionado no existe.',
            ]);

            // Verificar que el técnico esté disponible
            $tecnico = Tecnico::find($validated['tecnico_id']);
            if (!$tecnico->disponible) {
                return response()->json([
                    'success' => false,
                    'message' => 'El técnico no está disponible para asignación.',
                ], 422);
            }

            $puestoTrabajo->update([
                'tecnico_id' => $validated['tecnico_id'],
            ]);

            $puestoTrabajo->load(['taller.sede', 'tecnico']);

            return response()->json([
                'success' => true,
                'message' => 'Técnico asignado exitosamente al puesto de trabajo.',
                'data' => $puestoTrabajo,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error al asignar técnico: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al asignar el técnico.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Desasignar técnico de un puesto de trabajo.
     */
    public function desasignarTecnico(PuestoTrabajo $puestoTrabajo): JsonResponse
    {
        try {
            if (!$puestoTrabajo->tieneTecnicoAsignado()) {
                return response()->json([
                    'success' => false,
                    'message' => 'El puesto no tiene técnico asignado.',
                ], 422);
            }

            $puestoTrabajo->update([
                'tecnico_id' => null,
            ]);

            $puestoTrabajo->load(['taller.sede']);

            return response()->json([
                'success' => true,
                'message' => 'Técnico desasignado exitosamente del puesto de trabajo.',
                'data' => $puestoTrabajo,
            ]);
        } catch (\Exception $e) {
            Log::error('Error al desasignar técnico: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al desasignar el técnico.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Obtener disponibilidad del puesto para una fecha.
     */
    public function disponibilidad(Request $request, PuestoTrabajo $puestoTrabajo): JsonResponse
    {
        try {
            $validated = $request->validate([
                'fecha' => 'required|date|after_or_equal:today',
            ], [
                'fecha.required' => 'La fecha es obligatoria.',
                'fecha.date' => 'La fecha debe ser una fecha válida.',
                'fecha.after_or_equal' => 'La fecha no puede ser anterior a hoy.',
            ]);

            $citas = $puestoTrabajo->citas()
                ->where('fecha', $validated['fecha'])
                ->whereIn('estado', ['programada', 'confirmada'])
                ->orderBy('hora_inicio')
                ->get(['hora_inicio', 'hora_fin', 'estado', 'id']);

            return response()->json([
                'success' => true,
                'data' => [
                    'puesto' => $puestoTrabajo->only(['id', 'numero_puesto', 'area_especialidad']),
                    'fecha' => $validated['fecha'],
                    'citas' => $citas,
                    'total_citas' => $citas->count(),
                ],
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error al obtener disponibilidad: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener la disponibilidad.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
