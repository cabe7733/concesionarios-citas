<?php

namespace App\Http\Controllers;

use App\Models\Vehiculo;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class VehiculoController extends Controller
{
    /**
     * Display a listing of vehiculos.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Vehiculo::with('propietario');

            // Filtro por propietario
            if ($request->has('propietario_id')) {
                $query->where('propietario_id', $request->propietario_id);
            }

            // Búsqueda por placa parcial
            if ($request->has('placa')) {
                $query->where('placa', 'like', '%' . strtoupper($request->placa) . '%');
            }

            // Filtro por marca
            if ($request->has('marca')) {
                $query->where('marca', 'like', '%' . $request->marca . '%');
            }

            $vehiculos = $query->get();

            return response()->json([
                'success' => true,
                'data' => $vehiculos,
            ]);
        } catch (\Exception $e) {
            Log::error('Error al listar vehículos: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener los vehículos.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Store a newly created vehiculo.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'propietario_id' => 'required|exists:propietarios,id',
                'placa' => 'required|string|max:10|unique:vehiculos,placa',
                'marca' => 'required|string|max:50',
                'linea_estilo' => 'required|string|max:100',
                'modelo_año' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            ], [
                'propietario_id.required' => 'El propietario es obligatorio.',
                'propietario_id.exists' => 'El propietario seleccionado no existe.',
                'placa.required' => 'La placa es obligatoria.',
                'placa.unique' => 'Esta placa ya está registrada.',
                'marca.required' => 'La marca es obligatoria.',
                'linea_estilo.required' => 'La línea/estilo es obligatoria.',
                'modelo_año.required' => 'El año del modelo es obligatorio.',
                'modelo_año.min' => 'El año del modelo no puede ser anterior a 1900.',
                'modelo_año.max' => 'El año del modelo no puede ser superior al próximo año.',
            ]);

            $vehiculo = Vehiculo::create($validated);
            $vehiculo->load('propietario');

            return response()->json([
                'success' => true,
                'message' => 'Vehículo creado exitosamente.',
                'data' => $vehiculo,
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error al crear vehículo: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al crear el vehículo.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified vehiculo.
     */
    public function show(Vehiculo $vehiculo): JsonResponse
    {
        try {
            $vehiculo->load('propietario');

            return response()->json([
                'success' => true,
                'data' => $vehiculo,
            ]);
        } catch (\Exception $e) {
            Log::error('Error al obtener vehículo: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener el vehículo.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update the specified vehiculo.
     */
    public function update(Request $request, Vehiculo $vehiculo): JsonResponse
    {
        try {
            $validated = $request->validate([
                'propietario_id' => 'sometimes|exists:propietarios,id',
                'placa' => [
                    'sometimes',
                    'string',
                    'max:10',
                    Rule::unique('vehiculos')->ignore($vehiculo->id),
                ],
                'marca' => 'sometimes|string|max:50',
                'linea_estilo' => 'sometimes|string|max:100',
                'modelo_año' => 'sometimes|integer|min:1900|max:' . (date('Y') + 1),
            ]);

            $vehiculo->update($validated);
            $vehiculo->load('propietario');

            return response()->json([
                'success' => true,
                'message' => 'Vehículo actualizado exitosamente.',
                'data' => $vehiculo,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error al actualizar vehículo: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar el vehículo.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Buscar vehículo por placa.
     */
    public function buscarPorPlaca(string $placa): JsonResponse
    {
        try {
            $vehiculo = Vehiculo::with('propietario')
                ->where('placa', strtoupper($placa))
                ->first();

            if (!$vehiculo) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vehículo no encontrado.',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $vehiculo,
            ]);
        } catch (\Exception $e) {
            Log::error('Error al buscar vehículo por placa: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al buscar el vehículo.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Obtener citas de un vehículo.
     */
    public function obtenerCitas(Vehiculo $vehiculo): JsonResponse
    {
        try {
            $citas = $vehiculo->citas()
                ->with('puestoTrabajo.taller.sede')
                ->orderBy('fecha', 'desc')
                ->orderBy('hora_inicio', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'vehiculo' => $vehiculo,
                    'citas' => $citas,
                    'total_citas' => $citas->count(),
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Error al obtener citas del vehículo: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener las citas.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
