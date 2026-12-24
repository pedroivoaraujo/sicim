import { createRouter, createWebHistory } from 'vue-router'
import HomeView from '../views/HomeView.vue'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      name: 'home',
      component: HomeView,
    },
    {
      path: '/classificacao',
      name: 'classification',
      component: () => import('../views/ModulePendingView.vue'),
      props: {
        title: 'Classificação Hornbostel-Sachs',
        description:
          'Visualização pública e hierárquica completa das categorias e subcategorias da taxonomia Hornbostel-Sachs.',
      },
    },
    {
      path: '/instrumentos',
      name: 'instruments',
      component: () => import('../views/ModulePendingView.vue'),
      props: {
        title: 'Catálogo de Instrumentos',
        description:
          'Consulta pública ao acervo de instrumentos musicais classificados no SICIM.',
      },
    },
    {
      path: '/area-restrita',
      name: 'restricted-area',
      component: () => import('../views/ModulePendingView.vue'),
      props: {
        title: 'Área Restrita',
        description:
          'Ambiente autenticado exclusivo para o cadastro de novos níveis da classificação Hornbostel-Sachs e novos instrumentos musicais.',
      },
    },
  ],
  scrollBehavior(to) {
    if (to.hash) {
      return { el: to.hash, behavior: 'smooth' }
    }
    return { top: 0 }
  },
})

export default router
