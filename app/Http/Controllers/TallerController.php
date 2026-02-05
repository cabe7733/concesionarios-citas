<?php

namespace App\Http\Controllers;

use App\Models\Taller;
use App\Http\Requests\StoreTallerRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class TallerController extends Controller
{
    /**
     * Display a listing of talleres.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Taller::with(['sede', 'puestosTrabajo']);

            // Filtro por sede
            if ($request->has('sede_id')) {
                $query->where('sede_id', $request->sede_id);
            }

            // Filtro por estado activo
            if ($request->has('activo')) {
                $query->where('activo', $request->boolean('activo'));
            }

            $talleres = $query->get();

            return response()->json([
                'success' => true,
                'data' => $talleres,
            ]);
        } catch (\Exception $e) {
            Log::error('Error al listar talleres: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener los talleres.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Store a newly created taller.
     */
    public function store(StoreTallerRequest $request): JsonResponse
    {
        try {
            $taller = Taller::create($request->validated());
            $taller->load(['sede', 'puestosTrabajo']);

            return response()->json([
                'success' => true,
                'message' => 'Taller creado exitosamente.',
                'data' => $taller,
            ], 201);
        } catch (\Exception $e) {
            Log::error('Error al crear taller: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al crear el taller.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified taller.
     */
    public function show(Taller $taller): JsonResponse
    {
        try {
            $taller->load(['sede', 'puestosTrabajo.tecnico']);

            return response()->json([
                'success' => true,
                'data' => $taller,
            ]);
        } catch (\Exception $e) {
            Log::error('Error al obtener taller: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener el taller.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update the specified taller.
     */
    public function update(StoreTallerRequest $request, Taller $taller): JsonResponse
    {
        try {
            $taller->update($request->validated());
            $taller->load(['sede', 'puestosTrabajo']);

            return response()->json([
                'success' => true,
                'message' => 'Taller actualizado exitosamente.',
                'data' => $taller,
            ]);
        } catch (\Exception $e) {
            Log::error('Error al actualizar taller: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar el taller.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove the specified taller (soft delete - marcar como inactivo).
     */
    public function destroy(Taller $taller): JsonResponse
    {
        try {
            $taller->update(['activo' => false]);

            return response()->json([
                'success' => true,
                'message' => 'Taller desactivado exitosamente.',
            ]);
        } catch (\Exception $e) {
            Log::error('Error al desactivar taller: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al desactivar el taller.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
