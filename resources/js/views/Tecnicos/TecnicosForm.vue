<template>
  <div class="max-w-2xl mx-auto">
    <router-link to="/tecnicos" class="text-blue-600 hover:text-blue-800 flex items-center mb-6">
      <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
      </svg>
      Volver
    </router-link>

    <h1 class="text-3xl font-bold text-gray-900 mb-6">Nuevo Técnico</h1>

    <div class="bg-white rounded-lg shadow p-6">
      <form @submit.prevent="submitForm" class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Nombres *</label>
            <input v-model="form.nombres" type="text" required class="input-field" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Apellidos *</label>
            <input v-model="form.apellidos" type="text" required class="input-field" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Tipo Documento *</label>
            <select v-model="form.tipo_documento" required class="input-field">
              <option value="">Seleccione</option>
              <option value="CC">CC</option>
              <option value="CE">CE</option>
              <option value="TI">TI</option>
              <option value="PEP">PEP</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Número Documento *</label>
            <input v-model="form.numero_documento" type="text" required class="input-field" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Especialidad *</label>
            <input v-model="form.especialidad" type="text" required class="input-field" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Celular *</label>
            <input v-model="form.celular" type="tel" required class="input-field" />
          </div>
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
            <input v-model="form.email" type="email" required class="input-field" />
          </div>
        </div>

        <div class="flex space-x-3 pt-4">
          <button type="submit" class="btn-primary" :disabled="loading">
            {{ loading ? 'Guardando...' : 'Guardar' }}
          </button>
          <router-link to="/tecnicos" class="btn-secondary">Cancelar</router-link>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import tecnicosService from '../../services/tecnicosService';
import { useToastStore } from '../../stores/toast';

const router = useRouter();
const toast = useToastStore();
const loading = ref(false);

const form = ref({
  tipo_documento: '',
  numero_documento: '',
  nombres: '',
  apellidos: '',
  especialidad: '',
  celular: '',
  email: '',
  disponible: true,
});

const submitForm = async () => {
  loading.value = true;
  try {
    await tecnicosService.create(form.value);
    toast.success('Éxito', 'Técnico creado correctamente');
    router.push('/tecnicos');
  } catch (error) {
    toast.error('Error', error.response?.data?.message || 'No se pudo crear el técnico');
  } finally {
    loading.value = false;
  }
};
</script>
