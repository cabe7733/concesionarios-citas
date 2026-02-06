<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="sm:flex sm:items-center sm:justify-between">
      <div>
        <h1 class="text-3xl font-bold text-gray-900">Gestión de Citas</h1>
        <p class="mt-2 text-sm text-gray-700">
          Administra las citas de servicio del concesionario
        </p>
      </div>
      <div class="mt-4 sm:mt-0">
        <router-link
          to="/citas/crear"
          class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors"
        >
          <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          Nueva Cita
        </router-link>
      </div>
    </div>

    <!-- Filtros -->
    <div class="bg-white rounded-lg shadow p-4">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Estado</label>
          <select
            v-model="filters.estado"
            @change="loadCitas"
            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
          >
            <option value="">Todos</option>
            <option value="programada">Programada</option>
            <option value="confirmada">Confirmada</option>
            <option value="atendida">Atendida</option>
            <option value="cancelada">Cancelada</option>
          </select>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Fecha</label>
          <input
            v-model="filters.fecha"
            @change="loadCitas"
            type="date"
            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
          />
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Placa</label>
          <input
            v-model="filters.placa"
            @input="debouncedSearch"
            type="text"
            placeholder="Buscar por placa..."
            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
          />
        </div>

        <div class="flex items-end">
          <button
            @click="clearFilters"
            class="w-full px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
          >
            Limpiar Filtros
          </button>
        </div>
      </div>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="flex justify-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
    </div>

    <!-- Tabla de Citas -->
    <div v-else class="bg-white rounded-lg shadow overflow-hidden">
      <!-- Tabla con datos -->
      <div v-if="citasList.length > 0" class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Fecha y Hora
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Vehículo
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Propietario
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Puesto
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Estado
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Acciones
              </th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="cita in citasList" :key="cita.id" class="hover:bg-gray-50 transition-colors">
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm font-medium text-gray-900">
                  {{ formatDate(cita.fecha) }}
                </div>
                <div class="text-sm text-gray-500">
                  {{ cita.hora_inicio }} - {{ cita.hora_fin }}
                </div>
              </td>
              <td class="px-6 py-4">
                <div class="text-sm font-medium text-gray-900">
                  {{ cita.vehiculo?.placa || 'N/A' }}
                </div>
                <div class="text-sm text-gray-500">
                  {{ cita.vehiculo?.marca || '' }} {{ cita.vehiculo?.linea_estilo || '' }}
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900">
                  {{ cita.vehiculo?.propietario?.nombre_completo || 'N/A' }}
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900">
                  {{ cita.puesto_trabajo?.numero_puesto || 'N/A' }}
                </div>
                <div class="text-sm text-gray-500">
                  {{ cita.puesto_trabajo?.taller?.nombre || '' }}
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span
                  class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full"
                  :class="getEstadoBadge(cita.estado)"
                >
                  {{ cita.estado }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                <router-link
                  :to="`/citas/${cita.id}`"
                  class="text-blue-600 hover:text-blue-900"
                >
                  Ver
                </router-link>
                <button
                  v-if="cita.estado === 'programada'"
                  @click="confirmarCita(cita.id)"
                  class="text-green-600 hover:text-green-900"
                >
                  Confirmar
                </button>
                <button
                  v-if="['programada', 'confirmada'].includes(cita.estado)"
                  @click="showCancelModal(cita)"
                  class="text-red-600 hover:text-red-900"
                >
                  Cancelar
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Empty State -->
      <div v-else class="text-center py-12">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
        </svg>
        <h3 class="mt-2 text-sm font-medium text-gray-900">No hay citas</h3>
        <p class="mt-1 text-sm text-gray-500">Comienza creando una nueva cita.</p>
      </div>
    </div>

    <!-- Modal de Cancelación -->
    <div v-if="showCancelDialog" class="fixed inset-0 z-50 overflow-y-auto">
      <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="cerrarModal"></div>

        <div class="relative bg-white rounded-lg shadow-xl max-w-md w-full p-6">
          <h3 class="text-lg font-medium text-gray-900 mb-4">Cancelar Cita</h3>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Motivo de cancelación
            </label>
            <textarea
              v-model="cancelMotivo"
              rows="3"
              class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              placeholder="Ingrese el motivo de la cancelación..."
            ></textarea>
          </div>

          <div class="flex space-x-3">
            <button
              @click="cancelarCita"
              class="flex-1 px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500"
            >
              Confirmar Cancelación
            </button>
            <button
              @click="cerrarModal"
              class="flex-1 px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500"
            >
              Cerrar
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import citasService from '../../services/citasService';
import { useToastStore } from '../../stores/toast';

const router = useRouter();
const toast = useToastStore();

const citasData = ref([]);
const loading = ref(false);
const filters = ref({
  estado: '',
  fecha: '',
  placa: '',
});

const showCancelDialog = ref(false);
const selectedCita = ref(null);
const cancelMotivo = ref('');

// Computed para asegurar que siempre tengamos un array
const citasList = computed(() => {
  return Array.isArray(citasData.value) ? citasData.value : [];
});

const loadCitas = async () => {
  loading.value = true;
  try {
    const params = {};
    if (filters.value.estado) params.estado = filters.value.estado;
    if (filters.value.fecha) params.fecha = filters.value.fecha;

    const response = await citasService.getAll(params);

    // Manejar diferentes estructuras de respuesta
    if (response.data.success && response.data.data) {
      citasData.value = Array.isArray(response.data.data) ? response.data.data : [];
    } else if (Array.isArray(response.data)) {
      citasData.value = response.data;
    } else {
      citasData.value = [];
    }
  } catch (error) {
    toast.error('Error', 'No se pudieron cargar las citas');
    console.error(error);
    citasData.value = [];
  } finally {
    loading.value = false;
  }
};

const confirmarCita = async (id) => {
  try {
    await citasService.confirmar(id);
    toast.success('Éxito', 'Cita confirmada correctamente');
    loadCitas();
  } catch (error) {
    toast.error('Error', 'No se pudo confirmar la cita');
    console.error(error);
  }
};

const showCancelModal = (cita) => {
  selectedCita.value = cita;
  cancelMotivo.value = '';
  showCancelDialog.value = true;
};

const cerrarModal = () => {
  showCancelDialog.value = false;
  selectedCita.value = null;
  cancelMotivo.value = '';
};

const cancelarCita = async () => {
  if (!selectedCita.value?.id) {
    toast.error('Error', 'No hay una cita seleccionada');
    return;
  }

  if (!cancelMotivo.value.trim()) {
    toast.warning('Atención', 'Debe ingresar un motivo de cancelación');
    return;
  }

  try {
    await citasService.cancelar(selectedCita.value.id, cancelMotivo.value);
    toast.success('Éxito', 'Cita cancelada correctamente');
    cerrarModal();
    loadCitas();
  } catch (error) {
    toast.error('Error', 'No se pudo cancelar la cita');
    console.error(error);
  }
};

const clearFilters = () => {
  filters.value = {
    estado: '',
    fecha: '',
    placa: '',
  };
  loadCitas();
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

// Debounce para búsqueda
let searchTimeout;
const debouncedSearch = () => {
  clearTimeout(searchTimeout);
  searchTimeout = setTimeout(() => {
    loadCitas();
  }, 500);
};

onMounted(() => {
  loadCitas();
});
</script>
