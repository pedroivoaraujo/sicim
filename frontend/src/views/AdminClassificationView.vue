<script setup>
import { computed, onMounted, ref } from 'vue'
import { RouterLink } from 'vue-router'
import {
  createLevel,
  createSuffix,
  deleteLevel,
  deleteSuffix,
  getLevelDetail,
  getNextLevelCode,
  listLevels,
  updateLevel,
  updateSuffix,
} from '@/services/classificationApi'

const loading = ref(false)
const currentLevel = ref(null)
const levels = ref([])
const feedback = ref({ type: '', text: '' })

// Formulário de Nível / Subnível
const levelFormOpen = ref(false)
const editingLevelId = ref(null)
const savingLevel = ref(false)
const levelForm = ref({
  code: '',
  name: '',
  description: '',
  name_en: '',
  description_en: '',
  name_es: '',
  description_es: '',
})

// Formulário de Sufixo (-)
const suffixFormOpen = ref(false)
const editingSuffixId = ref(null)
const savingSuffix = ref(false)
const suffixForm = ref({ code: '-', name: '', description: '' })

const cumulativeLines = computed(() => {
  if (!currentLevel.value?.cumulative_description) return []
  return currentLevel.value.cumulative_description.split('\n').filter(Boolean)
})

function setFeedback(type, text) {
  feedback.value = { type, text }
}

function clearFeedback() {
  feedback.value = { type: '', text: '' }
}

async function loadRoot() {
  loading.value = true
  try {
    const data = await listLevels()
    currentLevel.value = null
    levels.value = data.levels
  } catch (error) {
    setFeedback('danger', error.message)
  } finally {
    loading.value = false
  }
}

async function openLevel(levelId) {
  if (!levelId) {
    await loadRoot()
    return
  }

  loading.value = true
  try {
    const data = await getLevelDetail(levelId)
    currentLevel.value = data.level
    levels.value = data.level.children
  } catch (error) {
    setFeedback('danger', error.message)
  } finally {
    loading.value = false
  }
}

async function openCreateLevel() {
  clearFeedback()
  editingLevelId.value = null
  levelForm.value = {
    code: '',
    name: '',
    description: '',
    name_en: '',
    description_en: '',
    name_es: '',
    description_es: '',
  }
  levelFormOpen.value = true

  try {
    const data = await getNextLevelCode(currentLevel.value?.id ?? null)
    levelForm.value.code = data.code
  } catch (error) {
    setFeedback('danger', error.message)
  }
}

function openEditLevel(level) {
  clearFeedback()
  editingLevelId.value = level.id
  levelForm.value = {
    code: level.code,
    name: level.name,
    description: level.description,
    name_en: level.name_en || '',
    description_en: level.description_en || '',
    name_es: level.name_es || '',
    description_es: level.description_es || '',
  }
  levelFormOpen.value = true
}

async function submitLevelForm() {
  clearFeedback()
  savingLevel.value = true

  try {
    if (editingLevelId.value) {
      await updateLevel(editingLevelId.value, levelForm.value)
      setFeedback('success', 'Nível atualizado com sucesso.')
    } else {
      await createLevel({
        parent_id: currentLevel.value?.id ?? null,
        ...levelForm.value,
      })
      setFeedback('success', 'Novo nível cadastrado com sucesso.')
    }
    levelFormOpen.value = false
    await openLevel(currentLevel.value?.id ?? null)
  } catch (error) {
    setFeedback('danger', error.message)
  } finally {
    savingLevel.value = false
  }
}

async function handleDeleteLevel(level) {
  clearFeedback()
  if (!window.confirm(`Deseja remover o nível ${level.code} — ${level.name}?`)) {
    return
  }

  try {
    await deleteLevel(level.id)
    setFeedback('success', `Nível ${level.code} removido com sucesso.`)
    await openLevel(currentLevel.value?.id ?? null)
  } catch (error) {
    setFeedback('danger', error.message)
  }
}

function openCreateSuffix() {
  clearFeedback()
  editingSuffixId.value = null
  suffixForm.value = { code: '-', name: '', description: '' }
  suffixFormOpen.value = true
}

function openEditSuffix(suffix) {
  clearFeedback()
  editingSuffixId.value = suffix.id
  suffixForm.value = {
    code: suffix.code,
    name: suffix.name,
    description: suffix.description,
  }
  suffixFormOpen.value = true
}

async function submitSuffixForm() {
  clearFeedback()
  savingSuffix.value = true

  try {
    if (editingSuffixId.value) {
      await updateSuffix(editingSuffixId.value, suffixForm.value)
      setFeedback('success', 'Sufixo atualizado com sucesso.')
    } else {
      await createSuffix({
        level_id: currentLevel.value.id,
        ...suffixForm.value,
      })
      setFeedback('success', 'Sufixo cadastrado com sucesso.')
    }
    suffixFormOpen.value = false
    await openLevel(currentLevel.value.id)
  } catch (error) {
    setFeedback('danger', error.message)
  } finally {
    savingSuffix.value = false
  }
}

async function handleDeleteSuffix(suffix) {
  clearFeedback()
  if (!window.confirm(`Deseja remover o sufixo ${suffix.code} — ${suffix.name}?`)) {
    return
  }

  try {
    await deleteSuffix(suffix.id)
    setFeedback('success', `Sufixo ${suffix.code} removido com sucesso.`)
    await openLevel(currentLevel.value.id)
  } catch (error) {
    setFeedback('danger', error.message)
  }
}

onMounted(loadRoot)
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
        <li class="crumb">
          <RouterLink to="/area-restrita">Área Restrita</RouterLink>
        </li>
        <li class="crumb" data-active="active">
          <span>Níveis Hornbostel-Sachs</span>
        </li>
      </ol>
    </nav>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
      <div>
        <h1 class="text-up-04 text-bold mb-1">
          Gestão de Níveis Hornbostel-Sachs
        </h1>
        <p class="mb-0 text-gray-80">
          Cadastre, edite e remova níveis, subníveis, descrições organológicas cumulativas e
          sufixos (<code>-</code>).
        </p>
      </div>
      <div class="d-flex flex-wrap gap-2">
        <button type="button" class="br-button primary" @click="openCreateLevel">
          <i class="fas fa-plus mr-1" aria-hidden="true"></i>
          {{ currentLevel ? 'Adicionar subnível' : 'Adicionar novo nível' }}
        </button>
        <RouterLink class="br-button secondary" to="/area-restrita">
          Voltar
        </RouterLink>
      </div>
    </div>

    <!-- Mensagem de feedback -->
    <div
      v-if="feedback.text"
      class="br-message mb-4"
      :class="feedback.type === 'danger' ? 'danger' : 'success'"
      role="status"
    >
      <div class="icon">
        <i
          :class="feedback.type === 'danger' ? 'fas fa-times-circle fa-lg' : 'fas fa-check-circle fa-lg'"
          aria-hidden="true"
        ></i>
      </div>
      <div class="content">
        <span class="message-body">{{ feedback.text }}</span>
      </div>
      <div class="close">
        <button
          class="br-button circle small"
          type="button"
          aria-label="Fechar mensagem"
          @click="clearFeedback"
        >
          <i class="fas fa-times" aria-hidden="true"></i>
        </button>
      </div>
    </div>

    <!-- Navegação hierárquica da árvore -->
    <div class="br-card p-3 mb-4">
      <div class="d-flex flex-wrap align-items-center gap-2">
        <button
          type="button"
          class="br-button small"
          :class="!currentLevel ? 'primary' : 'secondary'"
          @click="openLevel(null)"
        >
          <i class="fas fa-layer-group mr-1" aria-hidden="true"></i>
          Nível 1 (Raiz)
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

      <!-- Descrição Organológica Cumulativa -->
      <div v-if="currentLevel" class="mt-3 pt-3 border-top">
        <div class="text-down-01 text-bold text-primary mb-1">
          Descrição Organológica Cumulativa ({{ currentLevel.code }} — {{ currentLevel.name }})
        </div>
        <ul class="mb-0 pl-3">
          <li v-for="(line, index) in cumulativeLines" :key="index" class="mb-1">
            {{ line }}
          </li>
        </ul>
      </div>
    </div>

    <!-- Formulário de Nível / Subnível -->
    <div v-if="levelFormOpen" class="br-card p-4 mb-4">
      <h2 class="text-up-02 text-bold mb-3">
        {{ editingLevelId ? 'Editar Nível' : 'Novo Nível / Subnível' }}
      </h2>
      <form @submit.prevent="submitLevelForm">
        <div class="row g-3">
          <div class="col-12 col-md-4">
            <div class="br-input">
              <label for="level-code">Código Hornbostel-Sachs</label>
              <input
                id="level-code"
                v-model="levelForm.code"
                type="text"
                placeholder="Ex.: 112.24"
                required
              />
            </div>
          </div>
          <div class="col-12 col-md-8">
            <div class="br-input">
              <label for="level-name">Nome da Categoria / Nível</label>
              <input
                id="level-name"
                v-model="levelForm.name"
                type="text"
                placeholder="Ex.: Idiofones raspados"
                required
              />
            </div>
          </div>
          <div class="col-12">
            <div class="br-textarea">
              <label for="level-description">Descrição Organológica (Português — A&amp;S)</label>
              <textarea
                id="level-description"
                v-model="levelForm.description"
                rows="3"
                placeholder="Descreva a característica organológica adicionada por este nível..."
                required
              ></textarea>
            </div>
          </div>
          <div class="col-12 col-md-6">
            <div class="br-input mb-2">
              <label for="level-name-en">Nome em Inglês (H-S / MIMO)</label>
              <input
                id="level-name-en"
                v-model="levelForm.name_en"
                type="text"
                placeholder="Ex.: Idiophones"
              />
            </div>
            <div class="br-textarea">
              <label for="level-description-en">Descrição em Inglês (H-S / MIMO)</label>
              <textarea
                id="level-description-en"
                v-model="levelForm.description_en"
                rows="3"
              ></textarea>
            </div>
          </div>
          <div class="col-12 col-md-6">
            <div class="br-input mb-2">
              <label for="level-name-es">Nome em Espanhol (B / JiN / UCM)</label>
              <input
                id="level-name-es"
                v-model="levelForm.name_es"
                type="text"
                placeholder="Ex.: Idiófonos"
              />
            </div>
            <div class="br-textarea">
              <label for="level-description-es">Descrição em Espanhol (B / JiN / UCM)</label>
              <textarea
                id="level-description-es"
                v-model="levelForm.description_es"
                rows="3"
              ></textarea>
            </div>
          </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-3">
          <button
            type="button"
            class="br-button secondary"
            @click="levelFormOpen = false"
          >
            Cancelar
          </button>
          <button type="submit" class="br-button primary" :disabled="savingLevel">
            {{ savingLevel ? 'Salvando...' : 'Salvar nível' }}
          </button>
        </div>
      </form>
    </div>

    <!-- Tabela de Níveis -->
    <div class="br-card p-3 mb-4">
      <div v-if="loading" class="p-4 text-center">
        <i class="fas fa-spinner fa-spin mr-1" aria-hidden="true"></i>
        Carregando níveis...
      </div>

      <div v-else-if="levels.length === 0" class="p-4 text-center text-gray-60">
        Nenhum subnível cadastrado neste nível até o momento.
      </div>

      <div v-else class="br-table" style="overflow-x: auto">
        <table>
          <thead>
            <tr>
              <th scope="col" class="text-nowrap">Código H-S</th>
              <th scope="col">Nome do Nível</th>
              <th scope="col">Descrição</th>
              <th scope="col" class="text-nowrap">Subníveis</th>
              <th scope="col" class="text-nowrap">Ações</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="level in levels" :key="level.id">
              <td class="text-nowrap">
                <span class="br-tag interaction small">{{ level.code }}</span>
              </td>
              <td class="text-bold">{{ level.name }}</td>
              <td>{{ level.description }}</td>
              <td class="text-center">{{ level.children_count }}</td>
              <td class="text-nowrap">
                <div class="d-flex flex-nowrap align-items-center gap-1">
                  <button
                    type="button"
                    class="br-button tertiary small"
                    aria-label="Abrir subníveis"
                    title="Subníveis"
                    @click="openLevel(level.id)"
                  >
                    <i class="fas fa-sitemap" aria-hidden="true"></i>
                  </button>
                  <button
                    type="button"
                    class="br-button tertiary small"
                    aria-label="Editar nível"
                    title="Editar nível"
                    @click="openEditLevel(level)"
                  >
                    <i class="fas fa-edit" aria-hidden="true"></i>
                  </button>
                  <button
                    type="button"
                    class="br-button tertiary small"
                    aria-label="Remover nível"
                    title="Remover nível"
                    @click="handleDeleteLevel(level)"
                  >
                    <i class="fas fa-trash-alt" aria-hidden="true"></i>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Seção de Sufixos (-) do Nível Atual -->
    <div v-if="currentLevel" class="br-card p-4">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
          <h2 class="text-up-02 text-bold mb-0">
            Sufixos (<code>-</code>) de {{ currentLevel.code }} · {{ currentLevel.name }}
          </h2>
          <p class="text-down-01 text-gray-80 mb-0">
            Características complementares não intrínsecas à estrutura principal.
          </p>
        </div>
        <button type="button" class="br-button secondary small" @click="openCreateSuffix">
          <i class="fas fa-plus mr-1" aria-hidden="true"></i>
          Adicionar sufixo (-)
        </button>
      </div>

      <div v-if="suffixFormOpen" class="p-3 mb-3 border rounded bg-light">
        <form @submit.prevent="submitSuffixForm">
          <div class="row g-3">
            <div class="col-12 col-md-3">
              <div class="br-input">
                <label for="suffix-code">Código do Sufixo</label>
                <input
                  id="suffix-code"
                  v-model="suffixForm.code"
                  type="text"
                  placeholder="Ex.: -71"
                  required
                />
              </div>
            </div>
            <div class="col-12 col-md-9">
              <div class="br-input">
                <label for="suffix-name">Nome do Sufixo</label>
                <input
                  id="suffix-name"
                  v-model="suffixForm.name"
                  type="text"
                  placeholder="Ex.: Friccionado por arco"
                  required
                />
              </div>
            </div>
            <div class="col-12">
              <div class="br-textarea">
                <label for="suffix-description">Descrição do Sufixo</label>
                <textarea
                  id="suffix-description"
                  v-model="suffixForm.description"
                  rows="2"
                  required
                ></textarea>
              </div>
            </div>
          </div>
          <div class="d-flex justify-content-end gap-2 mt-3">
            <button type="button" class="br-button tertiary small" @click="suffixFormOpen = false">
              Cancelar
            </button>
            <button type="submit" class="br-button primary small" :disabled="savingSuffix">
              {{ savingSuffix ? 'Salvando...' : 'Salvar sufixo' }}
            </button>
          </div>
        </form>
      </div>

      <div v-if="currentLevel.suffixes.length === 0" class="text-gray-60">
        Nenhum sufixo cadastrado neste nível.
      </div>

      <div v-else class="br-table">
        <table>
          <thead>
            <tr>
              <th scope="col">Sufixo</th>
              <th scope="col">Nome</th>
              <th scope="col">Descrição</th>
              <th scope="col">Ações</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="suffix in currentLevel.suffixes" :key="suffix.id">
              <td>
                <span class="br-tag warning small">{{ suffix.code }}</span>
              </td>
              <td class="text-bold">{{ suffix.name }}</td>
              <td>{{ suffix.description }}</td>
              <td>
                <div class="d-flex gap-1">
                  <button
                    type="button"
                    class="br-button tertiary small"
                    aria-label="Editar sufixo"
                    @click="openEditSuffix(suffix)"
                  >
                    <i class="fas fa-edit" aria-hidden="true"></i>
                  </button>
                  <button
                    type="button"
                    class="br-button tertiary small"
                    aria-label="Remover sufixo"
                    @click="handleDeleteSuffix(suffix)"
                  >
                    <i class="fas fa-trash-alt" aria-hidden="true"></i>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>
