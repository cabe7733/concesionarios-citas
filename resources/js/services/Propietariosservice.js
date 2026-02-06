import api from './api';

export default {
  getAll(params = {}) {
    return api.get('/propietarios', { params });
  },

  getById(id) {
    return api.get(`/propietarios/${id}`);
  },

  create(data) {
    return api.post('/propietarios', data);
  },

  update(id, data) {
    return api.put(`/propietarios/${id}`, data);
  },

  delete(id) {
    return api.delete(`/propietarios/${id}`);
  },

  buscarPorDocumento(documento) {
    return api.get(`/propietarios/buscar/documento/${documento}`);
  },

  buscarPorEmail(email) {
    return api.post('/propietarios/buscar/email', { email });
  },

  vehiculos(id) {
    return api.get(`/propietarios/${id}/vehiculos`);
  },

  historialCitas(id) {
    return api.get(`/propietarios/${id}/historial-citas`);
  },

  verificarExistencia(data) {
    return api.post('/propietarios/verificar-existencia', data);
  },
};
