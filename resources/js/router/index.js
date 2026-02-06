import { createRouter, createWebHistory } from 'vue-router';

const routes = [
  {
    path: '/',
    redirect: '/citas'
  },
  {
    path: '/citas',
    name: 'Citas',
    component: () => import('../views/Citas/CitasIndex.vue'),
    meta: { title: 'Gestión de Citas' }
  },
  {
    path: '/citas/crear',
    name: 'CitasCrear',
    component: () => import('../views/Citas/CitasForm.vue'),
    meta: { title: 'Nueva Cita' }
  },
  {
    path: '/citas/:id',
    name: 'CitasDetalle',
    component: () => import('../views/Citas/CitasDetalle.vue'),
    meta: { title: 'Detalle de Cita' }
  },
  {
    path: '/sedes',
    name: 'Sedes',
    component: () => import('../views/Sedes/SedesIndex.vue'),
    meta: { title: 'Sedes y Talleres' }
  },
  {
    path: '/sedes/:id',
    name: 'SedesDetalle',
    component: () => import('../views/Sedes/SedesDetalle.vue'),
    meta: { title: 'Detalle de Sede' }
  },
  {
    path: '/tecnicos',
    name: 'Tecnicos',
    component: () => import('../views/Tecnicos/TecnicosIndex.vue'),
    meta: { title: 'Técnicos' }
  },
  {
    path: '/tecnicos/crear',
    name: 'TecnicosCrear',
    component: () => import('../views/Tecnicos/TecnicosForm.vue'),
    meta: { title: 'Nuevo Técnico' }
  },
  {
    path: '/tecnicos/:id',
    name: 'TecnicosDetalle',
    component: () => import('../views/Tecnicos/TecnicosDetalle.vue'),
    meta: { title: 'Detalle de Técnico' }
  },
  {
    path: '/vehiculos',
    name: 'Vehiculos',
    component: () => import('../views/Vehiculos/VehiculosIndex.vue'),
    meta: { title: 'Vehículos' }
  },
  {
    path: '/vehiculos/:id',
    name: 'VehiculosDetalle',
    component: () => import('../views/Vehiculos/VehiculosDetalle.vue'),
    meta: { title: 'Detalle de Vehículo' }
  },
];

const router = createRouter({
  history: createWebHistory('/'),
  routes,
});

router.beforeEach((to, from, next) => {
  document.title = to.meta.title ? `${to.meta.title} - Sistema de Citas` : 'Sistema de Citas';
  next();
});

export default router;
