import api from './api';

export default {
  getAll(params = {}) {
    return api.get('/vehiculos', { params });
  },

  getById(id) {
    return api.get(`/vehiculos/${id}`);
  },

  create(data) {
    return api.post('/vehiculos', data);
  },

  update(id, data) {
    return api.put(`/vehiculos/${id}`, data);
  },

  buscarPorPlaca(placa) {
    return api.get(`/vehiculos/buscar/placa/${placa}`);
  },

  obtenerCitas(id) {
    return api.get(`/vehiculos/${id}/citas`);
  },
};
