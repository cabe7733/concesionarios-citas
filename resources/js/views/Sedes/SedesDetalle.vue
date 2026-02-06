<template>
  <div class="max-w-6xl mx-auto space-y-6">
    <router-link to="/sedes" class="text-blue-600 hover:text-blue-800 flex items-center mb-6">
      <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
      </svg>
      Volver
    </router-link>

    <div v-if="loading" class="flex justify-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
    </div>

    <div v-else-if="sede" class="space-y-6">
      <!-- Info Principal -->
      <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-start">
          <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ sede.nombre }}</h1>
            <p class="text-gray-600">{{ sede.direccion }}</p>
          </div>
          <span
            class="px-3 py-1 rounded-full text-sm font-semibold"
            :class="sede.activo ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'"
          >
            {{ sede.activo ? 'Activa' : 'Inactiva' }}
          </span>
        </div>
      </div>

      <!-- Estadísticas -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
          <div class="flex items-center">
            <div class="p-3 rounded-full bg-blue-100 text-blue-600">
              <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
              </svg>
            </div>
            <div class="ml-4">
              <p class="text-sm text-gray-500">Total Talleres</p>
              <p class="text-2xl font-bold text-gray-900">{{ estadisticas?.talleres?.total || 0 }}</p>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
          <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-100 text-green-600">
              <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div class="ml-4">
              <p class="text-sm text-gray-500">Talleres Activos</p>
              <p class="text-2xl font-bold text-gray-900">{{ estadisticas?.talleres?.activos || 0 }}</p>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
          <div class="flex items-center">
            <div class="p-3 rounded-full bg-purple-100 text-purple-600">
              <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
              </svg>
            </div>
            <div class="ml-4">
              <p class="text-sm text-gray-500">Total Puestos</p>
              <p class="text-2xl font-bold text-gray-900">{{ estadisticas?.puestos?.total || 0 }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Talleres -->
      <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
          <h2 class="text-xl font-semibold text-gray-900">Talleres</h2>
        </div>
        <div v-if="sede.talleres && sede.talleres.length > 0" class="divide-y divide-gray-200">
          <div
            v-for="taller in sede.talleres"
            :key="taller.id"
            class="p-6 hover:bg-gray-50 transition-colors"
          >
            <div class="flex justify-between items-start">
              <div class="flex-1">
                <h3 class="text-lg font-semibold text-gray-900">{{ taller.nombre }}</h3>
                <p class="text-sm text-gray-600 mt-1">{{ taller.direccion }}</p>
                <div class="mt-2 flex items-center space-x-4 text-sm">
                  <span class="text-gray-500">
                    Centro de costo: <span class="font-medium text-gray-900">{{ taller.centro_costo }}</span>
                  </span>
                  <span
                    class="px-2 py-1 text-xs rounded-full"
                    :class="taller.activo ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'"
                  >
                    {{ taller.activo ? 'Activo' : 'Inactivo' }}
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div v-else class="p-6 text-center text-gray-500">
          No hay talleres registrados en esta sede
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRoute } from 'vue-router';
import sedesService from '../../services/sedesService';
import { useToastStore } from '../../stores/toast';

const route = useRoute();
const toast = useToastStore();

const sede = ref(null);
const estadisticas = ref(null);
const loading = ref(false);

const loadSede = async () => {
  loading.value = true;
  try {
    const response = await sedesService.getById(route.params.id);
    if (response.data.success) {
      sede.value = response.data.data.sede || response.data.data;
      estadisticas.value = response.data.data.estadisticas;
    } else {
      sede.value = response.data.data || response.data;
    }
  } catch (error) {
    toast.error('Error', 'No se pudo cargar la sede');
    console.error(error);
  } finally {
    loading.value = false;
  }
};

onMounted(() => {
  loadSede();
});
</script>
