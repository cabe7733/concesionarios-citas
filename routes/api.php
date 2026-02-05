<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SedeController;
use App\Http\Controllers\TallerController;
use App\Http\Controllers\PuestoTrabajoController;
use App\Http\Controllers\TecnicoController;
use App\Http\Controllers\PropietarioController;
use App\Http\Controllers\VehiculoController;
use App\Http\Controllers\CitaController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {

    // ==================== SEDES ====================
    Route::apiResource('sedes', SedeController::class);
    Route::post('sedes/{sede}/reactivar', [SedeController::class, 'reactivar']);

    // ==================== TALLERES ====================
    Route::apiResource('talleres', TallerController::class);

    // ==================== PUESTOS DE TRABAJO ====================
    Route::apiResource('puestos-trabajo', PuestoTrabajoController::class);
    Route::post('puestos-trabajo/{puestoTrabajo}/asignar-tecnico', [PuestoTrabajoController::class, 'asignarTecnico']);
    Route::post('puestos-trabajo/{puestoTrabajo}/desasignar-tecnico', [PuestoTrabajoController::class, 'desasignarTecnico']);
    Route::get('puestos-trabajo/{puestoTrabajo}/disponibilidad', [PuestoTrabajoController::class, 'disponibilidad']);

    // ==================== TÉCNICOS ====================
    Route::apiResource('tecnicos', TecnicoController::class);
    Route::patch('tecnicos/{tecnico}/disponibilidad', [TecnicoController::class, 'cambiarDisponibilidad']);
    Route::get('tecnicos/buscar/especialidad', [TecnicoController::class, 'buscarPorEspecialidad']);
    Route::get('tecnicos/disponibles/sin-puesto', [TecnicoController::class, 'disponiblesSinPuesto']);
    Route::get('tecnicos/{tecnico}/historial-asignaciones', [TecnicoController::class, 'historialAsignaciones']);

    // ==================== PROPIETARIOS ====================
    Route::apiResource('propietarios', PropietarioController::class);
    Route::get('propietarios/buscar/documento/{documento}', [PropietarioController::class, 'buscarPorDocumento']);
    Route::post('propietarios/buscar/email', [PropietarioController::class, 'buscarPorEmail']);
    Route::get('propietarios/{propietario}/vehiculos', [PropietarioController::class, 'vehiculos']);
    Route::get('propietarios/{propietario}/historial-citas', [PropietarioController::class, 'historialCitas']);
    Route::post('propietarios/verificar-existencia', [PropietarioController::class, 'verificarExistencia']);

    // ==================== VEHÍCULOS ====================
    Route::apiResource('vehiculos', VehiculoController::class);
    Route::get('vehiculos/buscar/placa/{placa}', [VehiculoController::class, 'buscarPorPlaca']);
    Route::get('vehiculos/{vehiculo}/citas', [VehiculoController::class, 'obtenerCitas']);

    // ==================== CITAS ====================
    Route::apiResource('citas', CitaController::class);
    // Gestión de estados
    Route::post('citas/{cita}/confirmar', [CitaController::class, 'confirmar']);
    Route::post('citas/{cita}/atender', [CitaController::class, 'marcarAtendida']);
    Route::post('citas/{cita}/cancelar', [CitaController::class, 'cancelar']);
    // Consultas especiales
    Route::get('citas/horarios/disponibles', [CitaController::class, 'horariosDisponibles']);
    Route::get('citas/reporte/general', [CitaController::class, 'reporte']);
});

// Ruta de prueba
Route::get('/health', function () {
    return response()->json([
        'status' => 'OK',
        'message' => 'Sistema de Agenda de Citas - API funcionando correctamente',
        'timestamp' => now(),
    ]);
});
