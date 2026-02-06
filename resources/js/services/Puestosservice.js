import api from './api';

export default {
  getAll(params = {}) {
    return api.get('/puestos-trabajo', { params });
  },

  getById(id) {
    return api.get(`/puestos-trabajo/${id}`);
  },

  create(data) {
    return api.post('/puestos-trabajo', data);
  },

  update(id, data) {
    return api.put(`/puestos-trabajo/${id}`, data);
  },

  delete(id) {
    return api.delete(`/puestos-trabajo/${id}`);
  },

  asignarTecnico(id, tecnicoId) {
    return api.post(`/puestos-trabajo/${id}/asignar-tecnico`, { tecnico_id: tecnicoId });
  },

  desasignarTecnico(id) {
    return api.post(`/puestos-trabajo/${id}/desasignar-tecnico`);
  },

  disponibilidad(id, fecha) {
    return api.get(`/puestos-trabajo/${id}/disponibilidad`, { params: { fecha } });
  },
};
