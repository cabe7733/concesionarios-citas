<?php

namespace App\Http\Controllers;

use App\Models\Tecnico;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class TecnicoController extends Controller
{
    /**
     * Display a listing of tecnicos.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Tecnico::query();

            // Filtro por disponibilidad
            if ($request->has('disponible')) {
                $query->where('disponible', $request->boolean('disponible'));
            }

            // Filtro por especialidad
            if ($request->has('especialidad')) {
                $query->where('especialidad', 'like', '%' . $request->especialidad . '%');
            }

            // Búsqueda por nombre o apellido
            if ($request->has('buscar')) {
                $buscar = $request->buscar;
                $query->where(function ($q) use ($buscar) {
                    $q->where('nombres', 'like', '%' . $buscar . '%')
                      ->orWhere('apellidos', 'like', '%' . $buscar . '%')
                      ->orWhere('numero_documento', 'like', '%' . $buscar . '%');
                });
            }

            // Filtro por tipo de documento
            if ($request->has('tipo_documento')) {
                $query->where('tipo_documento', $request->tipo_documento);
            }

            $tecnicos = $query->get();

            // Agregar información adicional
            $tecnicosConInfo = $tecnicos->map(function ($tecnico) {
                $puestoActual = $tecnico->puestoActual();

                return [
                    'id' => $tecnico->id,
                    'tipo_documento' => $tecnico->tipo_documento,
                    'numero_documento' => $tecnico->numero_documento,
                    'nombres' => $tecnico->nombres,
                    'apellidos' => $tecnico->apellidos,
                    'nombre_completo' => $tecnico->nombre_completo,
                    'especialidad' => $tecnico->especialidad,
                    'celular' => $tecnico->celular,
                    'email' => $tecnico->email,
                    'disponible' => $tecnico->disponible,
                    'created_at' => $tecnico->created_at,
                    'updated_at' => $tecnico->updated_at,
                    'puesto_actual' => $puestoActual ? [
                        'id' => $puestoActual->id,
                        'numero_puesto' => $puestoActual->numero_puesto,
                        'taller' => $puestoActual->taller->nombre,
                        'sede' => $puestoActual->taller->sede->nombre,
                    ] : null,
                    'total_puestos_historicos' => $tecnico->puestosTrabajo()->count(),
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $tecnicosConInfo,
            ]);
        } catch (\Exception $e) {
            Log::error('Error al listar técnicos: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener los técnicos.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Store a newly created tecnico.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'tipo_documento' => ['required', Rule::in(['CC', 'CE', 'TI', 'PEP', 'NIT'])],
                'numero_documento' => 'required|string|max:20|unique:tecnicos,numero_documento',
                'nombres' => 'required|string|max:100',
                'apellidos' => 'required|string|max:100',
                'especialidad' => 'required|string|max:100',
                'celular' => 'required|string|max:15',
                'email' => 'required|email|max:100',
                'disponible' => 'boolean',
            ], [
                'tipo_documento.required' => 'El tipo de documento es obligatorio.',
                'tipo_documento.in' => 'El tipo de documento debe ser: CC, CE, TI, PEP o NIT.',
                'numero_documento.required' => 'El número de documento es obligatorio.',
                'numero_documento.unique' => 'Este número de documento ya está registrado.',
                'nombres.required' => 'Los nombres son obligatorios.',
                'apellidos.required' => 'Los apellidos son obligatorios.',
                'especialidad.required' => 'La especialidad es obligatoria.',
                'celular.required' => 'El número de celular es obligatorio.',
                'email.required' => 'El correo electrónico es obligatorio.',
                'email.email' => 'El correo electrónico debe ser válido.',
            ]);

            $tecnico = Tecnico::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Técnico creado exitosamente.',
                'data' => $tecnico,
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error al crear técnico: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al crear el técnico.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified tecnico.
     */
    public function show(Tecnico $tecnico): JsonResponse
    {
        try {
            // Cargar relaciones
            $tecnico->load([
                'puestosTrabajo' => function ($query) {
                    $query->with('taller.sede')
                          ->orderBy('created_at', 'desc');
                }
            ]);

            $puestoActual = $tecnico->puestoActual();

            // Estadísticas del técnico
            $estadisticas = [
                'puestos_asignados' => [
                    'historico' => $tecnico->puestosTrabajo()->count(),
                    'actual' => $puestoActual ? 1 : 0,
                ],
            ];

            // Si tiene puesto actual, agregar estadísticas de citas
            if ($puestoActual) {
                $estadisticas['citas_puesto_actual'] = [
                    'programadas' => $puestoActual->citas()->where('estado', 'programada')->count(),
                    'confirmadas' => $puestoActual->citas()->where('estado', 'confirmada')->count(),
                    'atendidas' => $puestoActual->citas()->where('estado', 'atendida')->count(),
                ];
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'tecnico' => $tecnico,
                    'puesto_actual' => $puestoActual,
                    'estadisticas' => $estadisticas,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Error al obtener técnico: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener el técnico.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update the specified tecnico.
     */
    public function update(Request $request, Tecnico $tecnico): JsonResponse
    {
        try {
            $validated = $request->validate([
                'tipo_documento' => ['sometimes', Rule::in(['CC', 'CE', 'TI', 'PEP', 'NIT'])],
                'numero_documento' => [
                    'sometimes',
                    'string',
                    'max:20',
                    Rule::unique('tecnicos')->ignore($tecnico->id),
                ],
                'nombres' => 'sometimes|string|max:100',
                'apellidos' => 'sometimes|string|max:100',
                'especialidad' => 'sometimes|string|max:100',
                'celular' => 'sometimes|string|max:15',
                'email' => 'sometimes|email|max:100',
                'disponible' => 'boolean',
            ], [
                'tipo_documento.in' => 'El tipo de documento debe ser: CC, CE, TI, PEP o NIT.',
                'numero_documento.unique' => 'Este número de documento ya está registrado.',
                'email.email' => 'El correo electrónico debe ser válido.',
            ]);

            $tecnico->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Técnico actualizado exitosamente.',
                'data' => $tecnico,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error al actualizar técnico: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar el técnico.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove the specified tecnico.
     * Nota: Solo se permite eliminar si no tiene puestos asignados actualmente.
     */
    public function destroy(Tecnico $tecnico): JsonResponse
    {
        try {
            // Verificar si tiene algún puesto activo asignado
            $tienePuestoActivo = $tecnico->puestosTrabajo()
                ->where('activo', true)
                ->exists();

            if ($tienePuestoActivo) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se puede eliminar el técnico porque tiene puestos de trabajo activos asignados.',
                ], 422);
            }

            // Marcar como no disponible en lugar de eliminar
            $tecnico->update(['disponible' => false]);

            return response()->json([
                'success' => true,
                'message' => 'Técnico marcado como no disponible exitosamente.',
            ]);
        } catch (\Exception $e) {
            Log::error('Error al eliminar técnico: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar el técnico.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Cambiar disponibilidad del técnico.
     */
    public function cambiarDisponibilidad(Request $request, Tecnico $tecnico): JsonResponse
    {
        try {
            $validated = $request->validate([
                'disponible' => 'required|boolean',
            ], [
                'disponible.required' => 'El estado de disponibilidad es obligatorio.',
                'disponible.boolean' => 'El estado de disponibilidad debe ser verdadero o falso.',
            ]);

            // Si se marca como no disponible y tiene puesto activo, advertir
            if (!$validated['disponible']) {
                $puestoActivo = $tecnico->puestosTrabajo()
                    ->where('activo', true)
                    ->first();

                if ($puestoActivo) {
                    return response()->json([
                        'success' => false,
                        'message' => 'El técnico tiene un puesto activo asignado. Primero debe desasignarse del puesto.',
                        'data' => [
                            'puesto_actual' => [
                                'id' => $puestoActivo->id,
                                'numero_puesto' => $puestoActivo->numero_puesto,
                                'taller' => $puestoActivo->taller->nombre,
                            ],
                        ],
                    ], 422);
                }
            }

            $tecnico->update(['disponible' => $validated['disponible']]);

            $mensaje = $validated['disponible']
                ? 'Técnico marcado como disponible exitosamente.'
                : 'Técnico marcado como no disponible exitosamente.';

            return response()->json([
                'success' => true,
                'message' => $mensaje,
                'data' => $tecnico,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error al cambiar disponibilidad del técnico: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al cambiar la disponibilidad.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Buscar técnicos por especialidad.
     */
    public function buscarPorEspecialidad(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'especialidad' => 'required|string',
                'disponible' => 'boolean',
            ], [
                'especialidad.required' => 'La especialidad es obligatoria.',
            ]);

            $query = Tecnico::where('especialidad', 'like', '%' . $validated['especialidad'] . '%');

            if (isset($validated['disponible'])) {
                $query->where('disponible', $validated['disponible']);
            }

            $tecnicos = $query->get();

            return response()->json([
                'success' => true,
                'data' => $tecnicos,
                'total' => $tecnicos->count(),
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error al buscar técnicos: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al buscar técnicos.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Obtener técnicos disponibles sin puesto asignado.
     */
    public function disponiblesSinPuesto(): JsonResponse
    {
        try {
            $tecnicos = Tecnico::disponibles()
                ->whereDoesntHave('puestosTrabajo', function ($query) {
                    $query->where('activo', true);
                })
                ->get();

            return response()->json([
                'success' => true,
                'data' => $tecnicos,
                'total' => $tecnicos->count(),
            ]);
        } catch (\Exception $e) {
            Log::error('Error al obtener técnicos disponibles: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener técnicos disponibles.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Obtener historial de asignaciones de un técnico.
     */
    public function historialAsignaciones(Tecnico $tecnico): JsonResponse
    {
        try {
            $historial = $tecnico->puestosTrabajo()
                ->with('taller.sede')
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function ($puesto) {
                    return [
                        'puesto_id' => $puesto->id,
                        'numero_puesto' => $puesto->numero_puesto,
                        'area_especialidad' => $puesto->area_especialidad,
                        'taller' => $puesto->taller->nombre,
                        'sede' => $puesto->taller->sede->nombre,
                        'activo' => $puesto->activo,
                        'fecha_asignacion' => $puesto->created_at,
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => [
                    'tecnico' => $tecnico->only(['id', 'nombre_completo', 'especialidad']),
                    'historial' => $historial,
                    'total_asignaciones' => $historial->count(),
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Error al obtener historial de asignaciones: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener el historial de asignaciones.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
