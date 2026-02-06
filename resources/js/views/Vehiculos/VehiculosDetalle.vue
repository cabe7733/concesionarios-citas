<template>
  <div class="max-w-6xl mx-auto space-y-6">
    <router-link to="/vehiculos" class="text-blue-600 hover:text-blue-800 flex items-center mb-6">
      <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
      </svg>
      Volver
    </router-link>

    <div v-if="loading" class="flex justify-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
    </div>

    <div v-else-if="vehiculo" class="space-y-6">
      <!-- Info del Vehículo -->
      <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-start justify-between mb-6">
          <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">
              {{ vehiculo.marca }} {{ vehiculo.linea_estilo }}
            </h1>
            <div class="flex items-center space-x-4">
              <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-blue-100 text-blue-800">
                {{ vehiculo.placa }}
              </span>
              <span class="text-gray-600">Modelo {{ vehiculo.modelo_año }}</span>
            </div>
          </div>
        </div>

        <div class="border-t border-gray-200 pt-6">
          <h3 class="text-lg font-semibold text-gray-900 mb-4">Información del Propietario</h3>
          <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <dt class="text-sm font-medium text-gray-500">Nombre</dt>
              <dd class="mt-1 text-sm text-gray-900">{{ vehiculo.propietario?.nombre_completo || 'N/A' }}</dd>
            </div>
            <div>
              <dt class="text-sm font-medium text-gray-500">Documento</dt>
              <dd class="mt-1 text-sm text-gray-900">
                {{ vehiculo.propietario?.tipo_documento }} {{ vehiculo.propietario?.numero_documento || 'N/A' }}
              </dd>
            </div>
            <div>
              <dt class="text-sm font-medium text-gray-500">Celular</dt>
              <dd class="mt-1 text-sm text-gray-900">{{ vehiculo.propietario?.celular || 'N/A' }}</dd>
            </div>
            <div>
              <dt class="text-sm font-medium text-gray-500">Email</dt>
              <dd class="mt-1 text-sm text-gray-900">{{ vehiculo.propietario?.email || 'N/A' }}</dd>
            </div>
          </dl>
        </div>
      </div>

      <!-- Historial de Citas -->
      <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
          <h2 class="text-xl font-semibold text-gray-900">Historial de Citas</h2>
          <router-link
            to="/citas/crear"
            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 text-sm"
          >
            Nueva Cita
          </router-link>
        </div>

        <div v-if="citas && citas.length > 0" class="divide-y divide-gray-200">
          <div
            v-for="cita in citas"
            :key="cita.id"
            class="p-6 hover:bg-gray-50 transition-colors"
          >
            <div class="flex justify-between items-start">
              <div class="flex-1">
                <div class="flex items-center space-x-3 mb-2">
                  <span
                    class="px-2 py-1 text-xs rounded-full font-semibold"
                    :class="getEstadoBadge(cita.estado)"
                  >
                    {{ cita.estado }}
                  </span>
                  <span class="text-sm text-gray-600">
                    {{ formatDate(cita.fecha) }}
                  </span>
                </div>
                <p class="text-sm text-gray-900">
                  <strong>Horario:</strong> {{ cita.hora_inicio }} - {{ cita.hora_fin }}
                </p>
                <p class="text-sm text-gray-600 mt-1">
                  <strong>Puesto:</strong> {{ cita.puesto_trabajo?.numero_puesto }}
                  ({{ cita.puesto_trabajo?.taller?.nombre }})
                </p>
                <p v-if="cita.observaciones" class="text-sm text-gray-600 mt-1">
                  <strong>Observaciones:</strong> {{ cita.observaciones }}
                </p>
              </div>
              <router-link
                :to="`/citas/${cita.id}`"
                class="text-blue-600 hover:text-blue-800 text-sm font-medium"
              >
                Ver detalle →
              </router-link>
            </div>
          </div>
        </div>

        <div v-else class="p-6 text-center text-gray-500">
          <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
          </svg>
          <p>No hay citas registradas para este vehículo</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRoute } from 'vue-router';
import vehiculosService from '../../services/vehiculosService';
import { useToastStore } from '../../stores/toast';

const route = useRoute();
const toast = useToastStore();

const vehiculo = ref(null);
const citas = ref([]);
const loading = ref(false);

const loadVehiculo = async () => {
  loading.value = true;
  try {
    const [vehiculoRes, citasRes] = await Promise.all([
      vehiculosService.getById(route.params.id),
      vehiculosService.obtenerCitas(route.params.id)
    ]);

    vehiculo.value = vehiculoRes.data.success ? vehiculoRes.data.data : vehiculoRes.data;

    if (citasRes.data.success) {
      citas.value = citasRes.data.data.citas || citasRes.data.data;
    } else {
      citas.value = citasRes.data.data || citasRes.data;
    }
  } catch (error) {
    toast.error('Error', 'No se pudo cargar el vehículo');
    console.error(error);
  } finally {
    loading.value = false;
  }
};

const formatDate = (date) => {
  if (!date) return 'N/A';
  return new Date(date).toLocaleDateString('es-ES', {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  });
};

const getEstadoBadge = (estado) => {
  const badges = {
    programada: 'bg-yellow-100 text-yellow-800',
    confirmada: 'bg-blue-100 text-blue-800',
    atendida: 'bg-green-100 text-green-800',
    cancelada: 'bg-red-100 text-red-800',
  };
  return badges[estado] || 'bg-gray-100 text-gray-800';
};

onMounted(() => {
  loadVehiculo();
});
</script>
