<?php

namespace App\Http\Controllers;

use App\Models\Sede;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class SedeController extends Controller
{
    /**
     * Display a listing of sedes.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Sede::with(['talleres']);

            // Filtro por estado activo
            if ($request->has('activo')) {
                $query->where('activo', $request->boolean('activo'));
            }

            // Búsqueda por nombre
            if ($request->has('nombre')) {
                $query->where('nombre', 'like', '%' . $request->nombre . '%');
            }

            $sedes = $query->get();

            // Agregar estadísticas por sede
            $sedesConEstadisticas = $sedes->map(function ($sede) {
                return [
                    'id' => $sede->id,
                    'nombre' => $sede->nombre,
                    'direccion' => $sede->direccion,
                    'activo' => $sede->activo,
                    'created_at' => $sede->created_at,
                    'updated_at' => $sede->updated_at,
                    'estadisticas' => [
                        'total_talleres' => $sede->talleres->count(),
                        'talleres_activos' => $sede->talleres->where('activo', true)->count(),
                    ],
                    'talleres' => $sede->talleres,
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $sedesConEstadisticas,
            ]);
        } catch (\Exception $e) {
            Log::error('Error al listar sedes: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener las sedes.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Store a newly created sede.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'nombre' => 'required|string|max:100',
                'direccion' => 'required|string|max:255',
                'activo' => 'boolean',
            ], [
                'nombre.required' => 'El nombre es obligatorio.',
                'nombre.max' => 'El nombre no puede exceder 100 caracteres.',
                'direccion.required' => 'La dirección es obligatoria.',
                'direccion.max' => 'La dirección no puede exceder 255 caracteres.',
                'activo.boolean' => 'El campo activo debe ser verdadero o falso.',
            ]);

            $sede = Sede::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Sede creada exitosamente.',
                'data' => $sede,
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error al crear sede: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al crear la sede.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified sede.
     */
    public function show(Sede $sede): JsonResponse
    {
        try {
            $sede->load([
                'talleres.puestosTrabajo.tecnico',
                'talleres.puestosTrabajo.citas' => function ($query) {
                    $query->whereIn('estado', ['programada', 'confirmada'])
                          ->where('fecha', '>=', now()->toDateString());
                }
            ]);

            // Calcular estadísticas detalladas
            $estadisticas = [
                'talleres' => [
                    'total' => $sede->talleres->count(),
                    'activos' => $sede->talleres->where('activo', true)->count(),
                    'inactivos' => $sede->talleres->where('activo', false)->count(),
                ],
                'puestos' => [
                    'total' => $sede->talleres->sum(function ($taller) {
                        return $taller->puestosTrabajo->count();
                    }),
                    'activos' => $sede->talleres->sum(function ($taller) {
                        return $taller->puestosTrabajo->where('activo', true)->count();
                    }),
                    'con_tecnico' => $sede->talleres->sum(function ($taller) {
                        return $taller->puestosTrabajo->whereNotNull('tecnico_id')->count();
                    }),
                ],
                'citas_futuras' => $sede->talleres->sum(function ($taller) {
                    return $taller->puestosTrabajo->sum(function ($puesto) {
                        return $puesto->citas->count();
                    });
                }),
            ];

            return response()->json([
                'success' => true,
                'data' => [
                    'sede' => $sede,
                    'estadisticas' => $estadisticas,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Error al obtener sede: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener la sede.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update the specified sede.
     */
    public function update(Request $request, Sede $sede): JsonResponse
    {
        try {
            $validated = $request->validate([
                'nombre' => 'sometimes|string|max:100',
                'direccion' => 'sometimes|string|max:255',
                'activo' => 'boolean',
            ], [
                'nombre.max' => 'El nombre no puede exceder 100 caracteres.',
                'direccion.max' => 'La dirección no puede exceder 255 caracteres.',
                'activo.boolean' => 'El campo activo debe ser verdadero o falso.',
            ]);

            $sede->update($validated);
            $sede->load('talleres');

            return response()->json([
                'success' => true,
                'message' => 'Sede actualizada exitosamente.',
                'data' => $sede,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error al actualizar sede: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar la sede.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove the specified sede (soft delete - marcar como inactivo).
     */
    public function destroy(Sede $sede): JsonResponse
    {
        try {
            // Verificar si tiene talleres activos
            $talleresActivos = $sede->talleres()->where('activo', true)->count();

            if ($talleresActivos > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se puede desactivar la sede porque tiene talleres activos.',
                    'data' => [
                        'talleres_activos' => $talleresActivos,
                    ],
                ], 422);
            }

            $sede->update(['activo' => false]);

            return response()->json([
                'success' => true,
                'message' => 'Sede desactivada exitosamente.',
            ]);
        } catch (\Exception $e) {
            Log::error('Error al desactivar sede: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al desactivar la sede.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Reactivar una sede.
     */
    public function reactivar(Sede $sede): JsonResponse
    {
        try {
            $sede->update(['activo' => true]);

            return response()->json([
                'success' => true,
                'message' => 'Sede reactivada exitosamente.',
                'data' => $sede,
            ]);
        } catch (\Exception $e) {
            Log::error('Error al reactivar sede: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al reactivar la sede.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
