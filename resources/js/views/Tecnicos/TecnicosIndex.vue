<template>
  <div class="space-y-6">
    <div class="sm:flex sm:items-center sm:justify-between">
      <h1 class="text-3xl font-bold text-gray-900">Técnicos</h1>
      <router-link to="/tecnicos/crear" class="btn-primary">
        <svg class="w-5 h-5 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Nuevo Técnico
      </router-link>
    </div>

    <div v-if="loading" class="flex justify-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
    </div>

    <div v-else class="bg-white rounded-lg shadow overflow-hidden">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nombre</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Documento</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Especialidad</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Puesto Actual</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Acciones</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          <tr v-for="tecnico in tecnicos" :key="tecnico.id" class="hover:bg-gray-50">
            <td class="px-6 py-4">
              <div class="text-sm font-medium text-gray-900">{{ tecnico.nombre_completo }}</div>
              <div class="text-sm text-gray-500">{{ tecnico.email }}</div>
            </td>
            <td class="px-6 py-4 text-sm text-gray-900">{{ tecnico.numero_documento }}</td>
            <td class="px-6 py-4 text-sm text-gray-900">{{ tecnico.especialidad }}</td>
            <td class="px-6 py-4 text-sm">
              <span v-if="tecnico.puesto_actual" class="text-gray-900">
                {{ tecnico.puesto_actual.numero_puesto }}
              </span>
              <span v-else class="text-gray-400">Sin asignar</span>
            </td>
            <td class="px-6 py-4">
              <span
                class="px-2 py-1 text-xs rounded-full"
                :class="tecnico.disponible ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'"
              >
                {{ tecnico.disponible ? 'Disponible' : 'No disponible' }}
              </span>
            </td>
            <td class="px-6 py-4 text-sm space-x-2">
              <router-link :to="`/tecnicos/${tecnico.id}`" class="text-blue-600 hover:text-blue-800">
                Ver
              </router-link>
              <button
                @click="toggleDisponibilidad(tecnico)"
                class="text-gray-600 hover:text-gray-800"
              >
                {{ tecnico.disponible ? 'Desactivar' : 'Activar' }}
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import tecnicosService from '../../services/tecnicosService';
import { useToastStore } from '../../stores/toast';

const toast = useToastStore();
const tecnicos = ref([]);
const loading = ref(false);

const loadTecnicos = async () => {
  loading.value = true;
  try {
    const response = await tecnicosService.getAll();
    tecnicos.value = response.data.success ? response.data.data : response.data;
  } catch (error) {
    toast.error('Error', 'No se pudieron cargar los técnicos');
  } finally {
    loading.value = false;
  }
};

const toggleDisponibilidad = async (tecnico) => {
  try {
    await tecnicosService.cambiarDisponibilidad(tecnico.id, !tecnico.disponible);
    toast.success('Éxito', 'Disponibilidad actualizada');
    loadTecnicos();
  } catch (error) {
    toast.error('Error', error.response?.data?.message || 'No se pudo actualizar');
  }
};

onMounted(() => {
  loadTecnicos();
});
</script>
