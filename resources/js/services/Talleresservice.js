import api from './api';

export default {
  getAll(params = {}) {
    return api.get('/talleres', { params });
  },

  getById(id) {
    return api.get(`/talleres/${id}`);
  },

  create(data) {
    return api.post('/talleres', data);
  },

  update(id, data) {
    return api.put(`/talleres/${id}`, data);
  },

  delete(id) {
    return api.delete(`/talleres/${id}`);
  },
};
