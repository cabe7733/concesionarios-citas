<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="sm:flex sm:items-center sm:justify-between">
      <div>
        <h1 class="text-3xl font-bold text-gray-900">Sedes y Talleres</h1>
        <p class="mt-2 text-sm text-gray-700">Gestiona las sedes y talleres del concesionario</p>
      </div>
      <button
        @click="showCreateModal = true"
        class="mt-4 sm:mt-0 inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700"
      >
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Nueva Sede
      </button>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="flex justify-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
    </div>

    <!-- Grid de Sedes -->
    <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <div
        v-for="sede in sedes"
        :key="sede.id"
        class="bg-white rounded-lg shadow hover:shadow-lg transition-shadow p-6"
      >
        <div class="flex justify-between items-start mb-4">
          <h3 class="text-lg font-semibold text-gray-900">{{ sede.nombre }}</h3>
          <span
            class="px-2 py-1 text-xs rounded-full"
            :class="sede.activo ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'"
          >
            {{ sede.activo ? 'Activa' : 'Inactiva' }}
          </span>
        </div>

        <p class="text-sm text-gray-600 mb-4">{{ sede.direccion }}</p>

        <div class="flex items-center justify-between text-sm">
          <span class="text-gray-500">
            {{ sede.estadisticas?.total_talleres || 0 }} talleres
          </span>
          <router-link
            :to="`/sedes/${sede.id}`"
            class="text-blue-600 hover:text-blue-800 font-medium"
          >
            Ver detalles →
          </router-link>
        </div>
      </div>
    </div>

    <!-- Modal Crear Sede -->
    <div v-if="showCreateModal" class="fixed inset-0 z-50 overflow-y-auto">
      <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75" @click="showCreateModal = false"></div>
        <div class="relative bg-white rounded-lg shadow-xl max-w-md w-full p-6">
          <h3 class="text-lg font-medium mb-4">Nueva Sede</h3>
          <form @submit.prevent="createSede" class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Nombre *</label>
              <input
                v-model="form.nombre"
                type="text"
                required
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Dirección *</label>
              <textarea
                v-model="form.direccion"
                rows="3"
                required
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              ></textarea>
            </div>
            <div class="flex space-x-3">
              <button type="submit" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                Guardar
              </button>
              <button
                type="button"
                @click="showCreateModal = false"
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
import sedesService from '../../services/sedesService';
import { useToastStore } from '../../stores/toast';

const toast = useToastStore();
const sedes = ref([]);
const loading = ref(false);
const showCreateModal = ref(false);
const form = ref({ nombre: '', direccion: '', activo: true });

const loadSedes = async () => {
  loading.value = true;
  try {
    const response = await sedesService.getAll();
    sedes.value = response.data.success ? response.data.data : response.data;
  } catch (error) {
    toast.error('Error', 'No se pudieron cargar las sedes');
  } finally {
    loading.value = false;
  }
};

const createSede = async () => {
  try {
    await sedesService.create(form.value);
    toast.success('Éxito', 'Sede creada correctamente');
    showCreateModal.value = false;
    form.value = { nombre: '', direccion: '', activo: true };
    loadSedes();
  } catch (error) {
    toast.error('Error', 'No se pudo crear la sede');
  }
};

onMounted(() => {
  loadSedes();
});
</script>
