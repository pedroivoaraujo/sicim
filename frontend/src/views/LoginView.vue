<script setup>
import { ref } from 'vue'
import { RouterLink, useRoute, useRouter } from 'vue-router'
import { useAuth } from '@/stores/auth'

const route = useRoute()
const router = useRouter()
const { login } = useAuth()

const email = ref('')
const password = ref('')
const showPassword = ref(false)
const loading = ref(false)
const errorMessage = ref('')

async function handleSubmit() {
  errorMessage.value = ''
  loading.value = true

  try {
    await login(email.value.trim(), password.value)
    const redirectTarget =
      typeof route.query.redirect === 'string' && route.query.redirect.startsWith('/')
        ? route.query.redirect
        : '/area-restrita'
    await router.push(redirectTarget)
  } catch (error) {
    errorMessage.value =
      error instanceof Error ? error.message : 'Erro ao autenticar na Área Restrita.'
  } finally {
    loading.value = false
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
          <span>Área Restrita — Autenticação</span>
        </li>
      </ol>
    </nav>

    <div class="row justify-content-center">
      <div class="col-12 col-md-8 col-lg-5">
        <article class="br-card p-4">
          <div class="card-header text-center mb-3">
            <span class="sicim-hs-code mb-2" aria-hidden="true">
              <i class="fas fa-lock"></i>
            </span>
            <h1 class="text-up-03 text-bold mb-1">Acesso à Área Restrita</h1>
            <p class="text-down-01 text-gray-80 mb-0">
              Identifique-se para gerenciar níveis da classificação Hornbostel-Sachs e cadastrar
              instrumentos musicais.
            </p>
          </div>

          <div v-if="errorMessage" class="br-message danger mb-3" role="alert">
            <div class="icon">
              <i class="fas fa-times-circle fa-lg" aria-hidden="true"></i>
            </div>
            <div class="content">
              <span class="message-title">Falha na autenticação</span>
              <span class="message-body">{{ errorMessage }}</span>
            </div>
          </div>

          <form class="card-content" @submit.prevent="handleSubmit">
            <div class="br-input mb-3">
              <label for="login-email">E-mail</label>
              <input
                id="login-email"
                v-model="email"
                type="email"
                placeholder="nome@instituicao.br"
                autocomplete="email"
                required
              />
            </div>

            <div class="br-input input-button mb-4">
              <label for="login-password">Senha</label>
              <input
                id="login-password"
                v-model="password"
                :type="showPassword ? 'text' : 'password'"
                placeholder="Digite sua senha"
                autocomplete="current-password"
                required
              />
              <button
                class="br-button"
                type="button"
                :aria-label="showPassword ? 'Ocultar senha' : 'Mostrar senha'"
                @click="showPassword = !showPassword"
              >
                <i
                  :class="showPassword ? 'fas fa-eye-slash' : 'fas fa-eye'"
                  aria-hidden="true"
                ></i>
              </button>
            </div>

            <button
              class="br-button primary w-100 mb-3"
              type="submit"
              :disabled="loading"
            >
              <i
                :class="loading ? 'fas fa-spinner fa-spin mr-1' : 'fas fa-sign-in-alt mr-1'"
                aria-hidden="true"
              ></i>
              {{ loading ? 'Autenticando...' : 'Entrar na Área Restrita' }}
            </button>

            <div class="text-center">
              <RouterLink class="br-button tertiary small" to="/">
                <i class="fas fa-arrow-left mr-1" aria-hidden="true"></i>
                Voltar para a Página Inicial
              </RouterLink>
            </div>
          </form>
        </article>
      </div>
    </div>
  </div>
</template>
