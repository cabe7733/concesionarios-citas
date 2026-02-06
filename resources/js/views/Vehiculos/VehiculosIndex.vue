<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="sm:flex sm:items-center sm:justify-between">
      <div>
        <h1 class="text-3xl font-bold text-gray-900">Vehículos</h1>
        <p class="mt-2 text-sm text-gray-700">Gestiona los vehículos registrados</p>
      </div>
      <button
        @click="showCreateModal = true"
        class="mt-4 sm:mt-0 inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700"
      >
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Nuevo Vehículo
      </button>
    </div>

    <!-- Filtros -->
    <div class="bg-white rounded-lg shadow p-4">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Buscar</label>
          <input
            v-model="filters.buscar"
            @input="debouncedSearch"
            type="text"
            placeholder="Buscar por placa, marca..."
            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Marca</label>
          <input
            v-model="filters.marca"
            @input="debouncedSearch"
            type="text"
            placeholder="Filtrar por marca..."
            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
          />
        </div>
        <div class="flex items-end">
          <button
            @click="clearFilters"
            class="w-full px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50"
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

    <!-- Tabla de Vehículos -->
    <div v-else class="bg-white rounded-lg shadow overflow-hidden">
      <div v-if="vehiculos.length > 0" class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Placa</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Vehículo</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Modelo</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Propietario</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Contacto</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Acciones</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="vehiculo in vehiculos" :key="vehiculo.id" class="hover:bg-gray-50">
              <td class="px-6 py-4">
                <div class="text-sm font-bold text-gray-900">{{ vehiculo.placa }}</div>
              </td>
              <td class="px-6 py-4">
                <div class="text-sm font-medium text-gray-900">{{ vehiculo.marca }}</div>
                <div class="text-sm text-gray-500">{{ vehiculo.linea_estilo }}</div>
              </td>
              <td class="px-6 py-4 text-sm text-gray-900">{{ vehiculo.modelo_año }}</td>
              <td class="px-6 py-4">
                <div class="text-sm text-gray-900">{{ vehiculo.propietario?.nombre_completo || 'N/A' }}</div>
                <div class="text-sm text-gray-500">{{ vehiculo.propietario?.numero_documento || '' }}</div>
              </td>
              <td class="px-6 py-4">
                <div class="text-sm text-gray-900">{{ vehiculo.propietario?.celular || 'N/A' }}</div>
                <div class="text-sm text-gray-500">{{ vehiculo.propietario?.email || '' }}</div>
              </td>
              <td class="px-6 py-4 text-sm space-x-2">
                <router-link :to="`/vehiculos/${vehiculo.id}`" class="text-blue-600 hover:text-blue-800">
                  Ver
                </router-link>
                <button @click="editVehiculo(vehiculo)" class="text-gray-600 hover:text-gray-800">
                  Editar
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Empty State -->
      <div v-else class="text-center py-12">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
        </svg>
        <h3 class="mt-2 text-sm font-medium text-gray-900">No hay vehículos</h3>
        <p class="mt-1 text-sm text-gray-500">Comienza registrando un nuevo vehículo.</p>
      </div>
    </div>

    <!-- Modal Crear/Editar Vehículo -->
    <div v-if="showCreateModal || showEditModal" class="fixed inset-0 z-50 overflow-y-auto">
      <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75" @click="closeModal"></div>

        <div class="relative bg-white rounded-lg shadow-xl max-w-2xl w-full p-6">
          <h3 class="text-lg font-medium text-gray-900 mb-4">
            {{ showEditModal ? 'Editar Vehículo' : 'Nuevo Vehículo' }}
          </h3>

          <form @submit.prevent="submitForm" class="space-y-4">
            <!-- Buscar Propietario -->
            <div v-if="!showEditModal" class="bg-blue-50 border border-blue-200 rounded-lg p-4">
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Buscar Propietario por Documento
              </label>
              <div class="flex space-x-2">
                <input
                  v-model="buscarDocumento"
                  type="text"
                  placeholder="Número de documento"
                  class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                />
                <button
                  type="button"
                  @click="buscarPropietario"
                  class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700"
                >
                  Buscar
                </button>
              </div>
              <div v-if="propietarioEncontrado" class="mt-2 text-sm text-green-700">
                ✓ Propietario encontrado: {{ propietarioEncontrado.nombre_completo }}
              </div>
            </div>

            <!-- Datos del Vehículo -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Placa *</label>
                <input
                  v-model="form.placa"
                  type="text"
                  required
                  maxlength="6"
                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 uppercase"
                  placeholder="ABC123"
                />
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Marca *</label>
                <input
                  v-model="form.marca"
                  type="text"
                  required
                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                  placeholder="Toyota"
                />
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Línea/Estilo *</label>
                <input
                  v-model="form.linea_estilo"
                  type="text"
                  required
                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                  placeholder="Corolla"
                />
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Modelo/Año *</label>
                <input
                  v-model.number="form.modelo_año"
                  type="number"
                  required
                  :min="1900"
                  :max="new Date().getFullYear() + 1"
                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                  placeholder="2020"
                />
              </div>
            </div>

            <div class="flex space-x-3 pt-4">
              <button
                type="submit"
                :disabled="submitting || (!showEditModal && !propietarioEncontrado)"
                class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed"
              >
                {{ submitting ? 'Guardando...' : 'Guardar' }}
              </button>
              <button
                type="button"
                @click="closeModal"
                class="flex-1 px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300"
              >
                Cancelar
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import vehiculosService from '../../services/vehiculosService';
import propietariosService from '../../services/propietariosService';
import { useToastStore } from '../../stores/toast';

const toast = useToastStore();

const vehiculos = ref([]);
const loading = ref(false);
const submitting = ref(false);
const showCreateModal = ref(false);
const showEditModal = ref(false);

const filters = ref({
  buscar: '',
  marca: '',
});

const form = ref({
  id: null,
  propietario_id: null,
  placa: '',
  marca: '',
  linea_estilo: '',
  modelo_año: new Date().getFullYear(),
});

const buscarDocumento = ref('');
const propietarioEncontrado = ref(null);

const loadVehiculos = async () => {
  loading.value = true;
  try {
    const params = {};
    if (filters.value.placa) params.placa = filters.value.placa;
    if (filters.value.marca) params.marca = filters.value.marca;

    const response = await vehiculosService.getAll(params);
    vehiculos.value = response.data.success ? response.data.data : response.data;
  } catch (error) {
    toast.error('Error', 'No se pudieron cargar los vehículos');
    console.error(error);
  } finally {
    loading.value = false;
  }
};

const buscarPropietario = async () => {
  if (!buscarDocumento.value) {
    toast.warning('Atención', 'Ingrese un número de documento');
    return;
  }

  try {
    const response = await propietariosService.buscarPorDocumento(buscarDocumento.value);
    propietarioEncontrado.value = response.data.success ? response.data.data : response.data;
    form.value.propietario_id = propietarioEncontrado.value.id;
    toast.success('Éxito', 'Propietario encontrado');
  } catch (error) {
    toast.error('Error', 'Propietario no encontrado');
    propietarioEncontrado.value = null;
    form.value.propietario_id = null;
  }
};

const editVehiculo = (vehiculo) => {
  form.value = {
    id: vehiculo.id,
    propietario_id: vehiculo.propietario_id,
    placa: vehiculo.placa,
    marca: vehiculo.marca,
    linea_estilo: vehiculo.linea_estilo,
    modelo_año: vehiculo.modelo_año,
  };
  showEditModal.value = true;
};

const submitForm = async () => {
  submitting.value = true;
  try {
    if (showEditModal.value) {
      await vehiculosService.update(form.value.id, form.value);
      toast.success('Éxito', 'Vehículo actualizado correctamente');
    } else {
      await vehiculosService.create(form.value);
      toast.success('Éxito', 'Vehículo creado correctamente');
    }
    closeModal();
    loadVehiculos();
  } catch (error) {
    toast.error('Error', error.response?.data?.message || 'No se pudo guardar el vehículo');
  } finally {
    submitting.value = false;
  }
};

const closeModal = () => {
  showCreateModal.value = false;
  showEditModal.value = false;
  form.value = {
    id: null,
    propietario_id: null,
    placa: '',
    marca: '',
    linea_estilo: '',
    modelo_año: new Date().getFullYear(),
  };
  buscarDocumento.value = '';
  propietarioEncontrado.value = null;
};

const clearFilters = () => {
  filters.value = {
    buscar: '',
    marca: '',
  };
  loadVehiculos();
};

let searchTimeout;
const debouncedSearch = () => {
  clearTimeout(searchTimeout);
  searchTimeout = setTimeout(() => {
    loadVehiculos();
  }, 500);
};

onMounted(() => {
  loadVehiculos();
});
</script>
