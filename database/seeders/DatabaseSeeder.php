<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sede;
use App\Models\Taller;
use App\Models\PuestoTrabajo;
use App\Models\Tecnico;
use App\Models\Propietario;
use App\Models\Vehiculo;
use App\Models\Cita;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Crear Sedes
        $sedeNorte = Sede::create([
            'nombre' => 'Sede Norte',
            'direccion' => 'Av. Principal #123, Zona Norte',
            'activo' => true,
        ]);

        $sedeSur = Sede::create([
            'nombre' => 'Sede Sur',
            'direccion' => 'Calle 45 #67-89, Zona Sur',
            'activo' => true,
        ]);

        // Crear Talleres
        $tallerMecanica1 = Taller::create([
            'sede_id' => $sedeNorte->id,
            'nombre' => 'Taller Mecánica General',
            'direccion' => 'Av. Principal #123, Edificio A',
            'centro_costo' => '001',
            'activo' => true,
        ]);

        $tallerElectrico1 = Taller::create([
            'sede_id' => $sedeNorte->id,
            'nombre' => 'Taller Eléctrico y Electrónico',
            'direccion' => 'Av. Principal #123, Edificio B',
            'centro_costo' => '002',
            'activo' => true,
        ]);

        $tallerMecanica2 = Taller::create([
            'sede_id' => $sedeSur->id,
            'nombre' => 'Taller Mecánica y Latonería',
            'direccion' => 'Calle 45 #67-89',
            'centro_costo' => '003',
            'activo' => true,
        ]);

        // Crear Técnicos
        $tecnico1 = Tecnico::create([
            'tipo_documento' => 'CC',
            'numero_documento' => '1234567890',
            'nombres' => 'Juan Carlos',
            'apellidos' => 'Rodríguez García',
            'especialidad' => 'Mecánica General',
            'celular' => '3001234567',
            'email' => 'juan.rodriguez@concesionario.com',
            'disponible' => true,
        ]);

        $tecnico2 = Tecnico::create([
            'tipo_documento' => 'CC',
            'numero_documento' => '9876543210',
            'nombres' => 'María Fernanda',
            'apellidos' => 'López Martínez',
            'especialidad' => 'Electricidad Automotriz',
            'celular' => '3109876543',
            'email' => 'maria.lopez@concesionario.com',
            'disponible' => true,
        ]);

        $tecnico3 = Tecnico::create([
            'tipo_documento' => 'CC',
            'numero_documento' => '5555666677',
            'nombres' => 'Carlos Alberto',
            'apellidos' => 'Gómez Pérez',
            'especialidad' => 'Latonería y Pintura',
            'celular' => '3205556666',
            'email' => 'carlos.gomez@concesionario.com',
            'disponible' => true,
        ]);

        $tecnico4 = Tecnico::create([
            'tipo_documento' => 'CC',
            'numero_documento' => '4444333322',
            'nombres' => 'Ana Patricia',
            'apellidos' => 'Hernández Silva',
            'especialidad' => 'Diagnóstico Electrónico',
            'celular' => '3154443333',
            'email' => 'ana.hernandez@concesionario.com',
            'disponible' => true,
        ]);

        // Crear Puestos de Trabajo
        $puesto1 = PuestoTrabajo::create([
            'taller_id' => $tallerMecanica1->id,
            'tecnico_id' => $tecnico1->id,
            'numero_puesto' => 'P-001',
            'area_especialidad' => 'Mecánica General',
            'activo' => true,
        ]);

        $puesto2 = PuestoTrabajo::create([
            'taller_id' => $tallerMecanica1->id,
            'tecnico_id' => null, // Puesto sin técnico asignado
            'numero_puesto' => 'P-002',
            'area_especialidad' => 'Mecánica General',
            'activo' => true,
        ]);

        $puesto3 = PuestoTrabajo::create([
            'taller_id' => $tallerElectrico1->id,
            'tecnico_id' => $tecnico2->id,
            'numero_puesto' => 'E-001',
            'area_especialidad' => 'Electricidad',
            'activo' => true,
        ]);

        $puesto4 = PuestoTrabajo::create([
            'taller_id' => $tallerElectrico1->id,
            'tecnico_id' => $tecnico4->id,
            'numero_puesto' => 'E-002',
            'area_especialidad' => 'Electrónica',
            'activo' => true,
        ]);

        $puesto5 = PuestoTrabajo::create([
            'taller_id' => $tallerMecanica2->id,
            'tecnico_id' => $tecnico3->id,
            'numero_puesto' => 'L-001',
            'area_especialidad' => 'Latonería',
            'activo' => true,
        ]);

        // Crear Propietarios
        $propietario1 = Propietario::create([
            'tipo_documento' => 'CC',
            'numero_documento' => '80123456',
            'nombres' => 'Pedro Antonio',
            'apellidos' => 'Ramírez Castro',
            'celular' => '3001112222',
            'email' => 'pedro.ramirez@email.com',
        ]);

        $propietario2 = Propietario::create([
            'tipo_documento' => 'CC',
            'numero_documento' => '52987654',
            'nombres' => 'Laura Cristina',
            'apellidos' => 'Vargas Moreno',
            'celular' => '3113334444',
            'email' => 'laura.vargas@email.com',
        ]);

        $propietario3 = Propietario::create([
            'tipo_documento' => 'CC',
            'numero_documento' => '79456123',
            'nombres' => 'Roberto Carlos',
            'apellidos' => 'Díaz Jiménez',
            'celular' => '3205556666',
            'email' => 'roberto.diaz@email.com',
        ]);

        // Crear Vehículos
        $vehiculo1 = Vehiculo::create([
            'propietario_id' => $propietario1->id,
            'placa' => 'ABC123',
            'marca' => 'Toyota',
            'linea_estilo' => 'Corolla',
            'modelo_año' => 2020,
        ]);

        $vehiculo2 = Vehiculo::create([
            'propietario_id' => $propietario1->id,
            'placa' => 'XYZ789',
            'marca' => 'Chevrolet',
            'linea_estilo' => 'Spark GT',
            'modelo_año' => 2019,
        ]);

        $vehiculo3 = Vehiculo::create([
            'propietario_id' => $propietario2->id,
            'placa' => 'DEF456',
            'marca' => 'Renault',
            'linea_estilo' => 'Logan',
            'modelo_año' => 2021,
        ]);

        $vehiculo4 = Vehiculo::create([
            'propietario_id' => $propietario3->id,
            'placa' => 'GHI789',
            'marca' => 'Mazda',
            'linea_estilo' => 'CX-5',
            'modelo_año' => 2022,
        ]);

        // Crear Citas de ejemplo
        Cita::create([
            'puesto_trabajo_id' => $puesto1->id,
            'vehiculo_id' => $vehiculo1->id,
            'fecha' => now()->addDays(1)->format('Y-m-d'),
            'hora_inicio' => '08:00:00',
            'hora_fin' => '10:00:00',
            'duracion_minutos' => 120,
            'estado' => 'programada',
            'observaciones' => 'Cambio de aceite y filtros',
        ]);

        Cita::create([
            'puesto_trabajo_id' => $puesto1->id,
            'vehiculo_id' => $vehiculo2->id,
            'fecha' => now()->addDays(1)->format('Y-m-d'),
            'hora_inicio' => '10:30:00',
            'hora_fin' => '12:00:00',
            'duracion_minutos' => 90,
            'estado' => 'confirmada',
            'observaciones' => 'Revisión de frenos',
            'confirmada_at' => now(),
        ]);

        Cita::create([
            'puesto_trabajo_id' => $puesto3->id,
            'vehiculo_id' => $vehiculo3->id,
            'fecha' => now()->addDays(2)->format('Y-m-d'),
            'hora_inicio' => '14:00:00',
            'hora_fin' => '16:00:00',
            'duracion_minutos' => 120,
            'estado' => 'programada',
            'observaciones' => 'Diagnóstico eléctrico',
        ]);

        Cita::create([
            'puesto_trabajo_id' => $puesto5->id,
            'vehiculo_id' => $vehiculo4->id,
            'fecha' => now()->addDays(3)->format('Y-m-d'),
            'hora_inicio' => '09:00:00',
            'hora_fin' => '12:00:00',
            'duracion_minutos' => 180,
            'estado' => 'programada',
            'observaciones' => 'Reparación de golpe lateral',
        ]);

        echo "✅ Base de datos poblada exitosamente\n";
        echo "📊 Resumen:\n";
        echo "   - Sedes: " . Sede::count() . "\n";
        echo "   - Talleres: " . Taller::count() . "\n";
        echo "   - Técnicos: " . Tecnico::count() . "\n";
        echo "   - Puestos de Trabajo: " . PuestoTrabajo::count() . "\n";
        echo "   - Propietarios: " . Propietario::count() . "\n";
        echo "   - Vehículos: " . Vehiculo::count() . "\n";
        echo "   - Citas: " . Cita::count() . "\n";
    }
}
