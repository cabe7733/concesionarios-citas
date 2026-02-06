<template>
  <div class="max-w-4xl mx-auto">
    <div class="mb-6">
      <router-link to="/citas" class="text-blue-600 hover:text-blue-800 flex items-center">
        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
        Volver a Citas
      </router-link>
      <h1 class="text-3xl font-bold text-gray-900 mt-4">Nueva Cita</h1>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
      <form @submit.prevent="submitForm" class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <!-- Vehículo -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Vehículo *</label>
            <input
              v-model="form.placa"
              @blur="buscarVehiculo"
              type="text"
              placeholder="Placa del vehículo"
              class="input-field"
              required
            />
            <p v-if="vehiculoInfo" class="mt-1 text-sm text-gray-600">
              {{ vehiculoInfo }}
            </p>
          </div>

          <!-- Puesto de Trabajo -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Puesto de Trabajo *</label>
            <select v-model="form.puesto_trabajo_id">
                <option disabled value="">Seleccione un puesto</option>
                <option
                    v-for="puesto in puestos"
                    :key="puesto.id"
                    :value="puesto.id"
                >
                    {{ puesto.numero_puesto }} - {{ puesto.area_especialidad }}
                </option>
            </select>
          </div>

          <!-- Fecha -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Fecha *</label>
            <input
              v-model="form.fecha"
              type="date"
              :min="minDate"
              class="input-field"
              required
            />
          </div>

          <!-- Hora -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Hora de Inicio *</label>
            <input
              v-model="form.hora_inicio"
              type="time"
              class="input-field"
              required
            />
          </div>

          <!-- Duración -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Duración (minutos) *</label>
            <input
              v-model.number="form.duracion_minutos"
              type="number"
              min="15"
              max="480"
              class="input-field"
              required
            />
          </div>
        </div>

        <!-- Observaciones -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Observaciones</label>
          <textarea
            v-model="form.observaciones"
            rows="3"
            class="input-field"
            placeholder="Detalles del servicio..."
          ></textarea>
        </div>

        <!-- Botones -->
        <div class="flex space-x-3">
          <button type="submit" class="btn-primary" :disabled="loading">
            {{ loading ? 'Guardando...' : 'Crear Cita' }}
          </button>
          <router-link to="/citas" class="btn-secondary">
            Cancelar
          </router-link>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import citasService from '../../services/citasService';
import { useToastStore } from '../../stores/toast';
import puestosService from '../../services/Puestosservice';

const router = useRouter();
const toast = useToastStore();

const loading = ref(false);
const puestos = ref([]);
const vehiculoInfo = ref('');

const form = ref({
  vehiculo_id: null,
  placa: '',
  puesto_trabajo_id: '',
  fecha: '',
  hora_inicio: '',
  duracion_minutos: 60,
  observaciones: '',
});

const loadPuestos = async () => {
  const response = await puestosService.getAll();
  puestos.value = response.data.data ?? response.data;
};

const minDate = computed(() => {
  return new Date().toISOString().split('T')[0];
});

const buscarVehiculo = async () => {
  // Aquí iría la lógica para buscar el vehículo
  // Por ahora simplificado
};

const submitForm = async () => {
  loading.value = true;
  try {
    await citasService.create(form.value);
    toast.success('Éxito', 'Cita creada correctamente');
    router.push('/citas');
  } catch (error) {
    toast.error('Error', error.response?.data?.message || 'No se pudo crear la cita');
  } finally {
    loading.value = false;
  }
};

onMounted(() => {
  loadPuestos();
});
</script>
