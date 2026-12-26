<script setup>
import { computed, onMounted, ref } from 'vue'
import { RouterLink } from 'vue-router'
import { getLevelDetail, listLevels } from '@/services/classificationApi'

const loading = ref(false)
const search = ref('')
const currentLevel = ref(null)
const levels = ref([])
const errorMessage = ref('')

const cumulativeLines = computed(() => {
  if (!currentLevel.value?.cumulative_description) return []
  return currentLevel.value.cumulative_description.split('\n').filter(Boolean)
})

async function loadLevels() {
  loading.value = true
  errorMessage.value = ''
  try {
    const data = await listLevels({ search: search.value.trim() })
    currentLevel.value = null
    levels.value = data.levels
  } catch (error) {
    errorMessage.value = error.message
  } finally {
    loading.value = false
  }
}

async function openLevel(levelId) {
  if (!levelId) {
    search.value = ''
    await loadLevels()
    return
  }

  loading.value = true
  errorMessage.value = ''
  try {
    const data = await getLevelDetail(levelId)
    currentLevel.value = data.level
    levels.value = data.level.children
  } catch (error) {
    errorMessage.value = error.message
  } finally {
    loading.value = false
  }
}

onMounted(loadLevels)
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
          <span>Classificação Hornbostel-Sachs</span>
        </li>
      </ol>
    </nav>

    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
      <div>
        <h1 class="text-up-04 text-bold mb-1">Classificação Hornbostel-Sachs</h1>
        <p class="mb-0 text-gray-80">
          Navegue pelos níveis e subníveis da taxonomia organológica com descrições cumulativas.
        </p>
      </div>

      <form class="d-flex gap-2" role="search" @submit.prevent="loadLevels">
        <div class="br-input">
          <label for="hs-public-search" class="sr-only">Buscar código ou nível</label>
          <input
            id="hs-public-search"
            v-model="search"
            type="search"
            placeholder="Buscar código ou termo..."
          />
        </div>
        <button type="submit" class="br-button primary">Buscar</button>
      </form>
    </div>

    <div v-if="errorMessage" class="br-message danger mb-4" role="alert">
      <div class="icon">
        <i class="fas fa-times-circle fa-lg" aria-hidden="true"></i>
      </div>
      <div class="content">
        <span class="message-body">{{ errorMessage }}</span>
      </div>
    </div>

    <!-- Breadcrumb da Árvore -->
    <div class="br-card p-3 mb-4">
      <div class="d-flex flex-wrap align-items-center gap-2">
        <button
          type="button"
          class="br-button small"
          :class="!currentLevel ? 'primary' : 'secondary'"
          @click="openLevel(null)"
        >
          Todas as Grandes Classes
        </button>

        <template v-if="currentLevel">
          <template v-for="ancestor in currentLevel.ancestors" :key="ancestor.id">
            <i class="fas fa-chevron-right text-gray-60" aria-hidden="true"></i>
            <button
              type="button"
              class="br-button secondary small"
              @click="openLevel(ancestor.id)"
            >
              {{ ancestor.code }} · {{ ancestor.name }}
            </button>
          </template>
          <i class="fas fa-chevron-right text-gray-60" aria-hidden="true"></i>
          <span class="br-tag interaction">
            {{ currentLevel.code }} · {{ currentLevel.name }}
          </span>
        </template>
      </div>

      <div v-if="currentLevel" class="mt-3 pt-3 border-top">
        <div class="text-down-01 text-bold text-primary mb-1">
          Descrição Organológica Cumulativa
        </div>
        <ul class="mb-0 pl-3">
          <li v-for="(line, index) in cumulativeLines" :key="index" class="mb-1">
            {{ line }}
          </li>
        </ul>

        <div v-if="currentLevel.suffixes.length > 0" class="mt-3 pt-3 border-top">
          <div class="text-down-01 text-bold mb-2">Sufixos aplicáveis (-):</div>
          <div class="d-flex flex-wrap gap-2">
            <span
              v-for="suffix in currentLevel.suffixes"
              :key="suffix.id"
              class="br-tag warning"
              :title="suffix.description"
            >
              {{ suffix.code }} · {{ suffix.name }}
            </span>
          </div>
        </div>
      </div>
    </div>

    <div v-if="loading" class="p-4 text-center">
      <i class="fas fa-spinner fa-spin mr-1" aria-hidden="true"></i>
      Carregando classificação...
    </div>

    <div v-else-if="levels.length === 0" class="br-message info" role="status">
      <div class="icon">
        <i class="fas fa-info-circle fa-lg" aria-hidden="true"></i>
      </div>
      <div class="content">
        <span class="message-body">
          Nenhum subnível encontrado para esta seleção.
        </span>
      </div>
    </div>

    <div v-else class="row g-3">
      <div v-for="level in levels" :key="level.id" class="col-12 col-md-6">
        <article class="br-card sicim-hs-card p-3">
          <div class="card-header d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
              <span class="sicim-hs-code">{{ level.code }}</span>
              <h2 class="text-up-02 text-bold mb-0">{{ level.name }}</h2>
            </div>
            <span class="text-down-01 text-gray-60">
              {{ level.children_count }} subnível(is)
            </span>
          </div>
          <div class="card-content">
            <p class="mb-0">{{ level.description }}</p>
          </div>
          <div class="card-footer">
            <button
              type="button"
              class="br-button secondary small"
              @click="openLevel(level.id)"
            >
              Explorar nível e descrição cumulativa
            </button>
          </div>
        </article>
      </div>
    </div>
  </div>
</template>
