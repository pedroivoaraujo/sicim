<script setup>
import { ref } from 'vue'
import { RouterLink, useRouter } from 'vue-router'
import { useAuth } from '@/stores/auth'

const router = useRouter()
const { user, logout } = useAuth()
const loggingOut = ref(false)

async function handleLogout() {
  loggingOut.value = true
  try {
    await logout()
    await router.push({ name: 'restricted-login' })
  } finally {
    loggingOut.value = false
  }
}
</script>

<template>
  <div class="container-lg py-5">
    <nav class="br-breadcrumb mb-4" aria-label="Trilha de navegação">
      <ol class="crumb-list">
        <li class="crumb home">
          <RouterLink class="br-button circle" to="/" aria-label="Página inicial">
            <span class="sr-only">Página inicial</span>
            <i class="fas fa-home" aria-hidden="true"></i>
          </RouterLink>
        </li>
        <li class="crumb" data-active="active">
          <span>Área Restrita</span>
        </li>
      </ol>
    </nav>

    <div class="br-card p-4 mb-4">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
          <span class="br-tag success small mb-2">Sessão autenticada via Sanctum</span>
          <h1 class="text-up-04 text-bold mb-1">Área Restrita do SICIM</h1>
          <p class="mb-0 text-gray-80">
            Conectado como <strong>{{ user?.name }}</strong> ({{ user?.email }}).
          </p>
        </div>
        <button
          type="button"
          class="br-button secondary"
          :disabled="loggingOut"
          @click="handleLogout"
        >
          <i class="fas fa-sign-out-alt mr-1" aria-hidden="true"></i>
          {{ loggingOut ? 'Saindo...' : 'Encerrar sessão' }}
        </button>
      </div>
    </div>

    <div class="row g-3">
      <div class="col-12 col-md-6">
        <article class="br-card h-100 p-3">
          <div class="card-header d-flex align-items-center gap-2">
            <i class="fas fa-sitemap fa-lg text-primary" aria-hidden="true"></i>
            <h2 class="text-up-02 text-bold mb-0">
              Níveis da Classificação Hornbostel-Sachs
            </h2>
          </div>
          <div class="card-content">
            <p class="mb-3">
              Cadastro administrativo de níveis, subníveis, descrições cumulativas e sufixos
              (<code>-</code>).
            </p>
          </div>
          <div class="card-footer">
            <RouterLink class="br-button primary" to="/area-restrita/classificacao">
              Gerenciar níveis Hornbostel-Sachs
            </RouterLink>
          </div>
        </article>
      </div>

      <div class="col-12 col-md-6">
        <article class="br-card h-100 p-3">
          <div class="card-header d-flex align-items-center gap-2">
            <i class="fas fa-guitar fa-lg text-primary" aria-hidden="true"></i>
            <h2 class="text-up-02 text-bold mb-0">
              Cadastro de Instrumentos Musicais
            </h2>
          </div>
          <div class="card-content">
            <p class="mb-0">
              Catalogação de novos instrumentos com preenchimento assistido na árvore H-S e
              suporte a múltiplas classificações (<code>+</code>). Módulo preparado para o próximo
              Gate de Especificação.
            </p>
          </div>
        </article>
      </div>
    </div>
  </div>
</template>
