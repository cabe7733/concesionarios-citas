import api from './api';

export default {
  // Listar citas
  getAll(params = {}) {
    return api.get('/citas', { params });
  },

  // Obtener una cita
  getById(id) {
    return api.get(`/citas/${id}`);
  },

  // Crear cita
  create(data) {
    return api.post('/citas', data);
  },

  // Actualizar cita
  update(id, data) {
    return api.put(`/citas/${id}`, data);
  },

  // Confirmar cita
  confirmar(id) {
    return api.post(`/citas/${id}/confirmar`);
  },

  // Marcar como atendida
  atender(id) {
    return api.post(`/citas/${id}/atender`);
  },

  // Cancelar cita
  cancelar(id, motivo) {
    return api.post(`/citas/${id}/cancelar`, { motivo_cancelacion: motivo });
  },

  // Obtener horarios disponibles
  getHorariosDisponibles(puestoTrabajoId, fecha) {
    return api.get('/citas/horarios/disponibles', {
      params: { puesto_trabajo_id: puestoTrabajoId, fecha }
    });
  },

  // Obtener reporte
  getReporte(params) {
    return api.get('/citas/reporte/general', { params });
  },
};
