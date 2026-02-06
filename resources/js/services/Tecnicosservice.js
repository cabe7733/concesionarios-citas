import api from './api';

export default {
  getAll(params = {}) {
    return api.get('/tecnicos', { params });
  },

  getById(id) {
    return api.get(`/tecnicos/${id}`);
  },

  create(data) {
    return api.post('/tecnicos', data);
  },

  update(id, data) {
    return api.put(`/tecnicos/${id}`, data);
  },

  delete(id) {
    return api.delete(`/tecnicos/${id}`);
  },

  cambiarDisponibilidad(id, disponible) {
    return api.patch(`/tecnicos/${id}/disponibilidad`, { disponible });
  },

  buscarPorEspecialidad(params) {
    return api.get('/tecnicos/buscar/especialidad', { params });
  },

  disponiblesSinPuesto() {
    return api.get('/tecnicos/disponibles/sin-puesto');
  },

  historialAsignaciones(id) {
    return api.get(`/tecnicos/${id}/historial-asignaciones`);
  },
};
