<?php

namespace App\Http\Controllers;

use App\Models\Propietario;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class PropietarioController extends Controller
{
    /**
     * Display a listing of propietarios.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Propietario::with('vehiculos');

            // Búsqueda por nombre, apellido o documento
            if ($request->has('buscar')) {
                $buscar = $request->buscar;
                $query->where(function ($q) use ($buscar) {
                    $q->where('nombres', 'like', '%' . $buscar . '%')
                      ->orWhere('apellidos', 'like', '%' . $buscar . '%')
                      ->orWhere('numero_documento', 'like', '%' . $buscar . '%')
                      ->orWhere('email', 'like', '%' . $buscar . '%');
                });
            }

            // Filtro por tipo de documento
            if ($request->has('tipo_documento')) {
                $query->where('tipo_documento', $request->tipo_documento);
            }

            // Ordenamiento
            $sortBy = $request->get('sort_by', 'created_at');
            $sortOrder = $request->get('sort_order', 'desc');

            if (in_array($sortBy, ['apellidos', 'nombres', 'created_at'])) {
                $query->orderBy($sortBy, $sortOrder);
            }

            $propietarios = $query->get();

            // Agregar información adicional
            $propietariosConInfo = $propietarios->map(function ($propietario) {
                return [
                    'id' => $propietario->id,
                    'tipo_documento' => $propietario->tipo_documento,
                    'numero_documento' => $propietario->numero_documento,
                    'nombres' => $propietario->nombres,
                    'apellidos' => $propietario->apellidos,
                    'nombre_completo' => $propietario->nombre_completo,
                    'celular' => $propietario->celular,
                    'email' => $propietario->email,
                    'created_at' => $propietario->created_at,
                    'updated_at' => $propietario->updated_at,
                    'vehiculos' => $propietario->vehiculos,
                    'total_vehiculos' => $propietario->vehiculos->count(),
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $propietariosConInfo,
            ]);
        } catch (\Exception $e) {
            Log::error('Error al listar propietarios: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener los propietarios.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Store a newly created propietario.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'tipo_documento' => ['required', Rule::in(['CC', 'CE', 'TI', 'PEP', 'NIT'])],
                'numero_documento' => 'required|string|max:20|unique:propietarios,numero_documento',
                'nombres' => 'required|string|max:100',
                'apellidos' => 'required|string|max:100',
                'celular' => 'required|string|max:15',
                'email' => 'required|email|max:100|unique:propietarios,email',
            ], [
                'tipo_documento.required' => 'El tipo de documento es obligatorio.',
                'tipo_documento.in' => 'El tipo de documento debe ser: CC, CE, TI, PEP o NIT.',
                'numero_documento.required' => 'El número de documento es obligatorio.',
                'numero_documento.unique' => 'Este número de documento ya está registrado.',
                'nombres.required' => 'Los nombres son obligatorios.',
                'nombres.max' => 'Los nombres no pueden exceder 100 caracteres.',
                'apellidos.required' => 'Los apellidos son obligatorios.',
                'apellidos.max' => 'Los apellidos no pueden exceder 100 caracteres.',
                'celular.required' => 'El número de celular es obligatorio.',
                'celular.max' => 'El celular no puede exceder 15 caracteres.',
                'email.required' => 'El correo electrónico es obligatorio.',
                'email.email' => 'El correo electrónico debe ser válido.',
                'email.unique' => 'Este correo electrónico ya está registrado.',
            ]);

            $propietario = Propietario::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Propietario creado exitosamente.',
                'data' => $propietario,
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error al crear propietario: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al crear el propietario.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified propietario.
     */
    public function show(Propietario $propietario): JsonResponse
    {
        try {
            $propietario->load([
                'vehiculos.citas' => function ($query) {
                    $query->with('puestoTrabajo.taller.sede')
                          ->orderBy('fecha', 'desc')
                          ->orderBy('hora_inicio', 'desc');
                }
            ]);

            // Estadísticas del propietario
            $totalCitas = 0;
            $citasPorEstado = [
                'programadas' => 0,
                'confirmadas' => 0,
                'atendidas' => 0,
                'canceladas' => 0,
            ];

            foreach ($propietario->vehiculos as $vehiculo) {
                $totalCitas += $vehiculo->citas->count();

                foreach ($vehiculo->citas as $cita) {
                    switch ($cita->estado) {
                        case 'programada':
                            $citasPorEstado['programadas']++;
                            break;
                        case 'confirmada':
                            $citasPorEstado['confirmadas']++;
                            break;
                        case 'atendida':
                            $citasPorEstado['atendidas']++;
                            break;
                        case 'cancelada':
                            $citasPorEstado['canceladas']++;
                            break;
                    }
                }
            }

            $estadisticas = [
                'vehiculos' => [
                    'total' => $propietario->vehiculos->count(),
                ],
                'citas' => [
                    'total' => $totalCitas,
                    'por_estado' => $citasPorEstado,
                ],
            ];

            return response()->json([
                'success' => true,
                'data' => [
                    'propietario' => $propietario,
                    'estadisticas' => $estadisticas,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Error al obtener propietario: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener el propietario.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update the specified propietario.
     */
    public function update(Request $request, Propietario $propietario): JsonResponse
    {
        try {
            $validated = $request->validate([
                'tipo_documento' => ['sometimes', Rule::in(['CC', 'CE', 'TI', 'PEP', 'NIT'])],
                'numero_documento' => [
                    'sometimes',
                    'string',
                    'max:20',
                    Rule::unique('propietarios')->ignore($propietario->id),
                ],
                'nombres' => 'sometimes|string|max:100',
                'apellidos' => 'sometimes|string|max:100',
                'celular' => 'sometimes|string|max:15',
                'email' => [
                    'sometimes',
                    'email',
                    'max:100',
                    Rule::unique('propietarios')->ignore($propietario->id),
                ],
            ], [
                'tipo_documento.in' => 'El tipo de documento debe ser: CC, CE, TI, PEP o NIT.',
                'numero_documento.unique' => 'Este número de documento ya está registrado.',
                'email.email' => 'El correo electrónico debe ser válido.',
                'email.unique' => 'Este correo electrónico ya está registrado.',
            ]);

            $propietario->update($validated);
            $propietario->load('vehiculos');

            return response()->json([
                'success' => true,
                'message' => 'Propietario actualizado exitosamente.',
                'data' => $propietario,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error al actualizar propietario: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar el propietario.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove the specified propietario.
     * Nota: Solo se permite eliminar si no tiene vehículos registrados.
     */
    public function destroy(Propietario $propietario): JsonResponse
    {
        try {
            // Verificar si tiene vehículos
            if ($propietario->vehiculos()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se puede eliminar el propietario porque tiene vehículos registrados.',
                    'data' => [
                        'total_vehiculos' => $propietario->vehiculos()->count(),
                    ],
                ], 422);
            }

            $propietario->delete();

            return response()->json([
                'success' => true,
                'message' => 'Propietario eliminado exitosamente.',
            ]);
        } catch (\Exception $e) {
            Log::error('Error al eliminar propietario: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar el propietario.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Buscar propietario por número de documento.
     */
    public function buscarPorDocumento(string $documento): JsonResponse
    {
        try {
            $propietario = Propietario::with('vehiculos')
                ->where('numero_documento', $documento)
                ->first();

            if (!$propietario) {
                return response()->json([
                    'success' => false,
                    'message' => 'Propietario no encontrado.',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $propietario,
            ]);
        } catch (\Exception $e) {
            Log::error('Error al buscar propietario por documento: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al buscar el propietario.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Buscar propietario por email.
     */
    public function buscarPorEmail(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'email' => 'required|email',
            ], [
                'email.required' => 'El correo electrónico es obligatorio.',
                'email.email' => 'El correo electrónico debe ser válido.',
            ]);

            $propietario = Propietario::with('vehiculos')
                ->where('email', $validated['email'])
                ->first();

            if (!$propietario) {
                return response()->json([
                    'success' => false,
                    'message' => 'Propietario no encontrado.',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $propietario,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error al buscar propietario por email: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al buscar el propietario.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Obtener vehículos de un propietario.
     */
    public function vehiculos(Propietario $propietario): JsonResponse
    {
        try {
            $vehiculos = $propietario->vehiculos()
                ->with(['citas' => function ($query) {
                    $query->whereIn('estado', ['programada', 'confirmada'])
                          ->where('fecha', '>=', now()->toDateString())
                          ->orderBy('fecha', 'asc')
                          ->orderBy('hora_inicio', 'asc');
                }])
                ->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'propietario' => $propietario->only(['id', 'nombre_completo', 'numero_documento']),
                    'vehiculos' => $vehiculos,
                    'total_vehiculos' => $vehiculos->count(),
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Error al obtener vehículos del propietario: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener los vehículos.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Obtener historial completo de citas de un propietario.
     */
    public function historialCitas(Propietario $propietario): JsonResponse
    {
        try {
            $vehiculos = $propietario->vehiculos()
                ->with(['citas' => function ($query) {
                    $query->with(['puestoTrabajo.taller.sede'])
                          ->orderBy('fecha', 'desc')
                          ->orderBy('hora_inicio', 'desc');
                }])
                ->get();

            $todasLasCitas = [];
            foreach ($vehiculos as $vehiculo) {
                foreach ($vehiculo->citas as $cita) {
                    $todasLasCitas[] = [
                        'cita_id' => $cita->id,
                        'vehiculo' => $vehiculo->descripcion_completa,
                        'fecha' => $cita->fecha,
                        'hora_inicio' => $cita->hora_inicio,
                        'hora_fin' => $cita->hora_fin,
                        'estado' => $cita->estado,
                        'puesto' => $cita->puestoTrabajo->numero_puesto,
                        'taller' => $cita->puestoTrabajo->taller->nombre,
                        'sede' => $cita->puestoTrabajo->taller->sede->nombre,
                        'observaciones' => $cita->observaciones,
                    ];
                }
            }

            // Ordenar por fecha descendente
            usort($todasLasCitas, function ($a, $b) {
                return $b['fecha'] <=> $a['fecha'];
            });

            return response()->json([
                'success' => true,
                'data' => [
                    'propietario' => $propietario->only(['id', 'nombre_completo', 'numero_documento']),
                    'citas' => $todasLasCitas,
                    'total_citas' => count($todasLasCitas),
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Error al obtener historial de citas: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener el historial de citas.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Verificar si existe un propietario (para prevenir duplicados antes de crear).
     */
    public function verificarExistencia(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'numero_documento' => 'required_without:email|string',
                'email' => 'required_without:numero_documento|email',
            ], [
                'numero_documento.required_without' => 'Debe proporcionar número de documento o email.',
                'email.required_without' => 'Debe proporcionar número de documento o email.',
                'email.email' => 'El correo electrónico debe ser válido.',
            ]);

            $query = Propietario::query();

            if (!empty($validated['numero_documento'])) {
                $query->where('numero_documento', $validated['numero_documento']);
            }

            if (!empty($validated['email'])) {
                $query->orWhere('email', $validated['email']);
            }

            $propietario = $query->first();

            if ($propietario) {
                return response()->json([
                    'success' => true,
                    'existe' => true,
                    'data' => $propietario,
                ]);
            }

            return response()->json([
                'success' => true,
                'existe' => false,
                'message' => 'Propietario no encontrado. Puede proceder a crear uno nuevo.',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error al verificar existencia de propietario: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al verificar la existencia del propietario.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
