<template>
  <div class="space-y-6">
    <div class="sm:flex sm:items-center sm:justify-between">
      <div>
        <h1 class="text-3xl font-bold text-gray-900">Sedes y Talleres</h1>
        <p class="mt-2 text-sm text-gray-700">Gestiona las sedes del concesionario</p>
      </div>
    </div>

    <div v-if="loading" class="flex justify-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
    </div>

    <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <div
        v-for="sede in sedes"
        :key="sede.id"
        class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow"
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
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import sedesService from '../../services/sedesService';
import { useToastStore } from '../../stores/toast';

const toast = useToastStore();
const sedes = ref([]);
const loading = ref(false);

const loadSedes = async () => {
  loading.value = true;
  try {
    const response = await sedesService.getAll();
    sedes.value = response.data.data;
  } catch (error) {
    toast.error('Error', 'No se pudieron cargar las sedes');
  } finally {
    loading.value = false;
  }
};

onMounted(() => {
  loadSedes();
});
</script>
