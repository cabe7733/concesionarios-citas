<template>
  <div class="space-y-6">
    <div class="sm:flex sm:items-center sm:justify-between">
      <h1 class="text-3xl font-bold text-gray-900">Técnicos</h1>
      <router-link to="/tecnicos/crear" class="btn-primary">
        Nuevo Técnico
      </router-link>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nombre</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Especialidad</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Acciones</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          <tr v-for="tecnico in tecnicos" :key="tecnico.id">
            <td class="px-6 py-4">{{ tecnico.nombre_completo }}</td>
            <td class="px-6 py-4">{{ tecnico.especialidad }}</td>
            <td class="px-6 py-4">
              <span
                class="px-2 py-1 text-xs rounded-full"
                :class="tecnico.disponible ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'"
              >
                {{ tecnico.disponible ? 'Disponible' : 'No disponible' }}
              </span>
            </td>
            <td class="px-6 py-4">
              <router-link :to="`/tecnicos/${tecnico.id}`" class="text-blue-600 hover:text-blue-800">
                Ver
              </router-link>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
const tecnicos = ref([]);
onMounted(() => {
  // Cargar técnicos
});
</script>
