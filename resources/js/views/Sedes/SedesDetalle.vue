<template>
  <div class="max-w-6xl mx-auto">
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
      <div class="bg-white rounded-lg shadow p-6">
        <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ sede.nombre }}</h1>
        <p class="text-gray-600">{{ sede.direccion }}</p>
      </div>

      <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-semibold mb-4">Talleres</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div
            v-for="taller in sede.talleres"
            :key="taller.id"
            class="border rounded-lg p-4"
          >
            <h3 class="font-semibold">{{ taller.nombre }}</h3>
            <p class="text-sm text-gray-600">Centro de costo: {{ taller.centro_costo }}</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRoute } from 'vue-router';
import sedesService from '../../services/sedesService';

const route = useRoute();
const sede = ref(null);
const loading = ref(false);

onMounted(async () => {
  loading.value = true;
  try {
    const response = await sedesService.getById(route.params.id);
    sede.value = response.data.data.sede;
  } finally {
    loading.value = false;
  }
});
</script>
