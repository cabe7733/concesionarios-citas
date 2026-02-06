<template>
  <div class="max-w-4xl mx-auto">
    <router-link to="/tecnicos" class="text-blue-600 hover:text-blue-800 flex items-center mb-6">
      <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
      </svg>
      Volver
    </router-link>

    <div v-if="loading" class="flex justify-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
    </div>

    <div v-else-if="tecnico" class="space-y-6">
      <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-start mb-4">
          <h1 class="text-3xl font-bold text-gray-900">{{ tecnico.nombre_completo }}</h1>
          <span
            class="px-3 py-1 rounded-full text-sm font-semibold"
            :class="tecnico.disponible ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'"
          >
            {{ tecnico.disponible ? 'Disponible' : 'No disponible' }}
          </span>
        </div>

        <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <dt class="text-sm font-medium text-gray-500">Documento</dt>
            <dd class="mt-1 text-sm text-gray-900">{{ tecnico.tipo_documento }} {{ tecnico.numero_documento }}</dd>
          </div>
          <div>
            <dt class="text-sm font-medium text-gray-500">Especialidad</dt>
            <dd class="mt-1 text-sm text-gray-900">{{ tecnico.especialidad }}</dd>
          </div>
          <div>
            <dt class="text-sm font-medium text-gray-500">Email</dt>
            <dd class="mt-1 text-sm text-gray-900">{{ tecnico.email }}</dd>
          </div>
          <div>
            <dt class="text-sm font-medium text-gray-500">Celular</dt>
            <dd class="mt-1 text-sm text-gray-900">{{ tecnico.celular }}</dd>
          </div>
        </dl>
      </div>

      <div v-if="puesto_actual" class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-semibold mb-4">Puesto Actual</h2>
        <p class="text-gray-900">{{ puesto_actual.numero_puesto }} - {{ puesto_actual.taller }} ({{ puesto_actual.sede }})</p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRoute } from 'vue-router';
import tecnicosService from '../../services/tecnicosService';
import { useToastStore } from '../../stores/toast';

const route = useRoute();
const toast = useToastStore();

const tecnico = ref(null);
const puesto_actual = ref(null);
const loading = ref(false);

const loadTecnico = async () => {
  loading.value = true;
  try {
    const response = await tecnicosService.getById(route.params.id);
    if (response.data.success) {
      tecnico.value = response.data.data.tecnico || response.data.data;
      puesto_actual.value = response.data.data.puesto_actual;
    } else {
      tecnico.value = response.data.data || response.data;
    }
  } catch (error) {
    toast.error('Error', 'No se pudo cargar el técnico');
  } finally {
    loading.value = false;
  }
};

onMounted(() => {
  loadTecnico();
});
</script>
