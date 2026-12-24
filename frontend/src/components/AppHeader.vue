<script setup>
import { onBeforeUnmount, onMounted, ref } from 'vue'
import { RouterLink, useRouter } from 'vue-router'

const router = useRouter()
const searchTerm = ref('')
const menuOpen = ref(false)
const linksOpen = ref(false)
const linksContainer = ref(null)

function toggleMenu() {
  menuOpen.value = !menuOpen.value
  if (menuOpen.value) {
    linksOpen.value = false
  }
}

function closeMenu() {
  menuOpen.value = false
}

function toggleLinks() {
  linksOpen.value = !linksOpen.value
}

function closeLinks() {
  linksOpen.value = false
}

function handleKeydown(event) {
  if (event.key === 'Escape') {
    closeMenu()
    closeLinks()
  }
}

function handleClickOutside(event) {
  if (linksOpen.value && linksContainer.value && !linksContainer.value.contains(event.target)) {
    closeLinks()
  }
}

function submitHeaderSearch() {
  const query = searchTerm.value.trim()
  router.push({
    name: 'home',
    query: query ? { busca: query } : {},
    hash: '#acervo-destaque',
  })
}

onMounted(() => {
  window.addEventListener('keydown', handleKeydown)
  document.addEventListener('click', handleClickOutside)
})

onBeforeUnmount(() => {
  window.removeEventListener('keydown', handleKeydown)
  document.removeEventListener('click', handleClickOutside)
})
</script>

<template>
  <div>
    <a class="skip-link" href="#conteudo-principal">Ir para o conteúdo principal</a>

    <!-- Cabeçalho oficial GovBR-DS -->
    <header class="br-header" id="header">
      <div class="container-lg">
        <div class="header-top">
          <div class="header-logo">
            <RouterLink to="/" class="d-flex align-items-center text-decoration-none">
              <span class="sicim-hs-code mr-2" aria-hidden="true">
                <i class="fas fa-guitar"></i>
              </span>
              <span class="header-sign ml-1">SICIM</span>
            </RouterLink>
          </div>

          <div class="header-actions">
            <nav
              ref="linksContainer"
              aria-label="Links institucionais"
              class="header-links dropdown"
              :class="{ show: linksOpen }"
            >
              <button
                class="br-button circle small"
                type="button"
                data-toggle="dropdown"
                aria-label="Abrir links de navegação"
                :aria-expanded="linksOpen"
                @click="toggleLinks"
              >
                <i class="fas fa-ellipsis-v" aria-hidden="true"></i>
              </button>
              <div class="br-list">
                <div class="header">
                  <div class="title">Acesso Rápido</div>
                </div>
                <RouterLink class="br-item" to="/" @click="closeLinks">
                  Início
                </RouterLink>
                <RouterLink class="br-item" to="/classificacao" @click="closeLinks">
                  Classificação Hornbostel-Sachs
                </RouterLink>
                <RouterLink class="br-item" to="/instrumentos" @click="closeLinks">
                  Catálogo de Instrumentos
                </RouterLink>
                <RouterLink class="br-item" to="/area-restrita" @click="closeLinks">
                  <i class="fas fa-lock mr-1" aria-hidden="true"></i>
                  Área Restrita
                </RouterLink>
              </div>
            </nav>
          </div>
        </div>

        <div class="header-bottom">
          <div class="header-menu" id="menu-principal">
            <div class="header-menu-trigger">
              <button
                class="br-button small circle"
                type="button"
                aria-label="Menu"
                aria-controls="main-navigation"
                :aria-expanded="menuOpen"
                @click="toggleMenu"
              >
                <i class="fas fa-bars" aria-hidden="true"></i>
              </button>
            </div>
            <div class="header-info">
              <div class="header-title">Sistema de Classificação de Instrumentos Musicais</div>
              <div class="header-subtitle">
                Taxonomia Organológica Hornbostel-Sachs
              </div>
            </div>
          </div>

          <div class="header-search" id="busca-principal">
            <form class="br-input has-icon" role="search" @submit.prevent="submitHeaderSearch">
              <label for="header-search-input" class="sr-only">
                Buscar instrumento ou código Hornbostel-Sachs
              </label>
              <input
                id="header-search-input"
                v-model="searchTerm"
                type="search"
                placeholder="Buscar instrumento ou código (ex: 321.322)"
              />
              <button
                class="br-button circle small"
                type="submit"
                aria-label="Pesquisar no acervo"
              >
                <i class="fas fa-search" aria-hidden="true"></i>
              </button>
            </form>
          </div>
        </div>
      </div>
    </header>

    <!-- Menu Drawer oficial GovBR-DS (br-menu) -->
    <div
      id="main-navigation"
      class="br-menu"
      :class="{ active: menuOpen }"
      :aria-hidden="!menuOpen"
    >
      <div class="menu-container">
        <div class="menu-panel">
          <div class="menu-header">
            <div class="menu-title">
              <span class="sicim-hs-code mr-2" aria-hidden="true">
                <i class="fas fa-guitar"></i>
              </span>
              <span>SICIM</span>
            </div>
            <div class="menu-close">
              <button
                class="br-button circle"
                type="button"
                aria-label="Fechar o menu"
                @click="closeMenu"
              >
                <i class="fas fa-times" aria-hidden="true"></i>
              </button>
            </div>
          </div>

          <nav class="menu-body" aria-label="Menu principal">
            <RouterLink class="menu-item divider" to="/" @click="closeMenu">
              <span class="icon"><i class="fas fa-home" aria-hidden="true"></i></span>
              <span class="content">Início</span>
            </RouterLink>
            <RouterLink class="menu-item divider" to="/classificacao" @click="closeMenu">
              <span class="icon"><i class="fas fa-sitemap" aria-hidden="true"></i></span>
              <span class="content">Classificação Hornbostel-Sachs</span>
            </RouterLink>
            <RouterLink class="menu-item divider" to="/instrumentos" @click="closeMenu">
              <span class="icon"><i class="fas fa-guitar" aria-hidden="true"></i></span>
              <span class="content">Catálogo de Instrumentos</span>
            </RouterLink>
            <RouterLink class="menu-item divider" to="/area-restrita" @click="closeMenu">
              <span class="icon"><i class="fas fa-lock" aria-hidden="true"></i></span>
              <span class="content">Área Restrita</span>
            </RouterLink>
          </nav>
        </div>
        <div class="menu-scrim" tabindex="0" @click="closeMenu"></div>
      </div>
    </div>
  </div>
</template>
