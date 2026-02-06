import api from './api';

export default {
  getAll(params = {}) {
    return api.get('/sedes', { params });
  },

  getById(id) {
    return api.get(`/sedes/${id}`);
  },

  create(data) {
    return api.post('/sedes', data);
  },

  update(id, data) {
    return api.put(`/sedes/${id}`, data);
  },

  delete(id) {
    return api.delete(`/sedes/${id}`);
  },

  reactivar(id) {
    return api.post(`/sedes/${id}/reactivar`);
  },
};
