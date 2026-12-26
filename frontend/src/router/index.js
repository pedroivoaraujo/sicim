import { createRouter, createWebHistory } from 'vue-router'
import { useAuth } from '@/stores/auth'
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
      path: '/area-restrita/login',
      name: 'restricted-login',
      component: () => import('../views/LoginView.vue'),
      meta: { guestOnly: true },
    },
    {
      path: '/area-restrita',
      name: 'restricted-area',
      component: () => import('../views/RestrictedAreaView.vue'),
      meta: { requiresAuth: true },
    },
  ],
  scrollBehavior(to) {
    if (to.hash) {
      return { el: to.hash, behavior: 'smooth' }
    }
    return { top: 0 }
  },
})

router.beforeEach(async (to) => {
  const { isAuthenticated, ensureAuthChecked } = useAuth()
  await ensureAuthChecked()

  if (to.meta.requiresAuth && !isAuthenticated.value) {
    return {
      name: 'restricted-login',
      query: { redirect: to.fullPath },
    }
  }

  if (to.meta.guestOnly && isAuthenticated.value) {
    return { name: 'restricted-area' }
  }

  return true
})

export default router
