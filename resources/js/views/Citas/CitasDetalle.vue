<template>
  <div class="max-w-4xl mx-auto">
    <div class="mb-6">
      <router-link to="/citas" class="text-blue-600 hover:text-blue-800 flex items-center">
        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
        Volver
      </router-link>
      <h1 class="text-3xl font-bold text-gray-900 mt-4">Detalle de Cita</h1>
    </div>

    <div v-if="loading" class="flex justify-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
    </div>

    <div v-else-if="cita" class="space-y-6">
      <!-- Info Principal -->
      <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-start mb-4">
          <h2 class="text-xl font-semibold">Información de la Cita</h2>
          <span
            class="px-3 py-1 rounded-full text-sm font-semibold"
            :class="getEstadoBadge(cita.estado)"
          >
            {{ cita.estado }}
          </span>
        </div>

        <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <dt class="text-sm font-medium text-gray-500">Fecha</dt>
            <dd class="mt-1 text-sm text-gray-900">{{ formatDate(cita.fecha) }}</dd>
          </div>
          <div>
            <dt class="text-sm font-medium text-gray-500">Horario</dt>
            <dd class="mt-1 text-sm text-gray-900">{{ cita.hora_inicio }} - {{ cita.hora_fin }}</dd>
          </div>
          <div>
            <dt class="text-sm font-medium text-gray-500">Duración</dt>
            <dd class="mt-1 text-sm text-gray-900">{{ cita.duracion_minutos }} minutos</dd>
          </div>
          <div>
            <dt class="text-sm font-medium text-gray-500">Puesto</dt>
            <dd class="mt-1 text-sm text-gray-900">{{ cita.puesto_trabajo?.numero_puesto }}</dd>
          </div>
        </dl>

        <div v-if="cita.observaciones" class="mt-4 pt-4 border-t">
          <dt class="text-sm font-medium text-gray-500 mb-2">Observaciones</dt>
          <dd class="text-sm text-gray-900">{{ cita.observaciones }}</dd>
        </div>
      </div>

      <!-- Acciones -->
      <div class="flex space-x-3">
        <button
          v-if="cita.estado === 'programada'"
          @click="confirmar"
          class="btn-primary"
        >
          Confirmar Cita
        </button>
        <button
          v-if="['programada', 'confirmada'].includes(cita.estado)"
          @click="atender"
          class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700"
        >
          Marcar como Atendida
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRoute } from 'vue-router';
import citasService from '../../services/citasService';
import { useToastStore } from '../../stores/toast';

const route = useRoute();
const toast = useToastStore();

const cita = ref(null);
const loading = ref(false);

const loadCita = async () => {
  loading.value = true;
  try {
    const response = await citasService.getById(route.params.id);
    cita.value = response.data.data;
  } catch (error) {
    toast.error('Error', 'No se pudo cargar la cita');
  } finally {
    loading.value = false;
  }
};

const confirmar = async () => {
  try {
    await citasService.confirmar(cita.value.id);
    toast.success('Éxito', 'Cita confirmada');
    loadCita();
  } catch (error) {
    toast.error('Error', 'No se pudo confirmar la cita');
  }
};

const atender = async () => {
  try {
    await citasService.atender(cita.value.id);
    toast.success('Éxito', 'Cita marcada como atendida');
    loadCita();
  } catch (error) {
    toast.error('Error', 'No se pudo actualizar la cita');
  }
};

const formatDate = (date) => {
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
  loadCita();
});
</script>
