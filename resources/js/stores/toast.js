import { defineStore } from 'pinia';
import { ref } from 'vue';

export const useToastStore = defineStore('toast', () => {
  const toasts = ref([]);
  let nextId = 0;

  const addToast = (toast) => {
    const id = nextId++;
    const newToast = {
      id,
      type: toast.type || 'info',
      title: toast.title || '',
      message: toast.message || '',
      duration: toast.duration || 5000,
    };

    toasts.value.push(newToast);

    // Auto remove después de la duración
    if (newToast.duration > 0) {
      setTimeout(() => {
        removeToast(id);
      }, newToast.duration);
    }

    return id;
  };

  const removeToast = (id) => {
    const index = toasts.value.findIndex(t => t.id === id);
    if (index > -1) {
      toasts.value.splice(index, 1);
    }
  };

  const success = (title, message = '') => {
    return addToast({ type: 'success', title, message });
  };

  const error = (title, message = '') => {
    return addToast({ type: 'error', title, message, duration: 7000 });
  };

  const warning = (title, message = '') => {
    return addToast({ type: 'warning', title, message });
  };

  const info = (title, message = '') => {
    return addToast({ type: 'info', title, message });
  };

  return {
    toasts,
    addToast,
    removeToast,
    success,
    error,
    warning,
    info,
  };
});
