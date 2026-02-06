<template>
  <div class="max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Nuevo Técnico</h1>
    <div class="bg-white rounded-lg shadow p-6">
      <form @submit.prevent="submitForm" class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Nombres *</label>
            <input v-model="form.nombres" type="text" class="input-field" required />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Apellidos *</label>
            <input v-model="form.apellidos" type="text" class="input-field" required />
          </div>
        </div>
        <div class="flex space-x-3">
          <button type="submit" class="btn-primary">Guardar</button>
          <router-link to="/tecnicos" class="btn-secondary">Cancelar</router-link>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
const form = ref({ nombres: '', apellidos: '' });
const submitForm = () => {};
</script>
