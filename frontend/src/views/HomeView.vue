<script setup>
import { computed, ref, watch } from 'vue'
import { RouterLink, useRoute } from 'vue-router'
import InstrumentDetailModal from '@/components/InstrumentDetailModal.vue'
import { hornbostelSachsClasses, showcaseInstruments } from '@/data/hornbostelSachsShowcase'

const route = useRoute()
const searchQuery = ref(typeof route.query.busca === 'string' ? route.query.busca : '')
const selectedClassCode = ref('')
const selectedInstrument = ref(null)

watch(
  () => route.query.busca,
  (newQuery) => {
    searchQuery.value = typeof newQuery === 'string' ? newQuery : ''
  },
)

const filteredInstruments = computed(() => {
  const term = searchQuery.value.trim().toLowerCase()

  return showcaseInstruments.filter((item) => {
    const matchesClass = !selectedClassCode.value || item.classCode === selectedClassCode.value
    if (!matchesClass) return false
    if (!term) return true

    return (
      item.name.toLowerCase().includes(term) ||
      item.hsCode.toLowerCase().includes(term) ||
      item.className.toLowerCase().includes(term) ||
      item.subcategory.toLowerCase().includes(term) ||
      item.origin.toLowerCase().includes(term)
    )
  })
})

function filterByClass(code) {
  selectedClassCode.value = selectedClassCode.value === code ? '' : code
  const section = document.getElementById('acervo-destaque')
  if (section) {
    section.scrollIntoView({ behavior: 'smooth' })
  }
}

function applyQuickSearch(term) {
  searchQuery.value = term
  const section = document.getElementById('acervo-destaque')
  if (section) {
    section.scrollIntoView({ behavior: 'smooth' })
  }
}

function clearFilters() {
  searchQuery.value = ''
  selectedClassCode.value = ''
}
</script>

<template>
  <div>
    <!-- Hero Organológico (GovBR-DS + MIMO + MVIM) -->
    <section class="sicim-hero" aria-labelledby="hero-title">
      <div class="container-lg">
        <div class="row align-items-center">
          <div class="col-12 col-lg-8 mb-4 mb-lg-0">
            <span class="sicim-hero__eyebrow">
              Classificação Organológica · Sistema Hornbostel-Sachs
            </span>
            <h1 id="hero-title" class="sicim-hero__title">
              Sistema de Classificação de Instrumentos Musicais
            </h1>
            <p class="sicim-hero__subtitle">
              Ferramenta pedagógica e técnica para auxiliar na identificação, descrição e
              classificação organológica de instrumentos musicais — em fontes visuais ou exemplares
              reais — a partir de uma tradução consistente para o português brasileiro do sistema
              Hornbostel-Sachs.
            </p>

            <!-- Busca Principal -->
            <form class="row g-2 align-items-end" role="search" @submit.prevent>
              <div class="col-12 col-sm-8">
                <div class="br-input large has-icon">
                  <label for="hero-search" class="text-white mb-1 d-block">
                    Pesquisar instrumento, código decimal ou família acústica
                  </label>
                  <input
                    id="hero-search"
                    v-model="searchQuery"
                    type="search"
                    placeholder="Ex.: Violão, Berimbau, 321.322, Idiofones..."
                  />
                  <button
                    class="br-button circle small"
                    type="button"
                    aria-label="Limpar busca"
                    v-if="searchQuery"
                    @click="searchQuery = ''"
                  >
                    <i class="fas fa-times" aria-hidden="true"></i>
                  </button>
                </div>
              </div>
              <div class="col-12 col-sm-4">
                <a class="br-button primary large w-100" href="#acervo-destaque">
                  <i class="fas fa-search mr-1" aria-hidden="true"></i>
                  Explorar acervo
                </a>
              </div>
            </form>

            <div class="d-flex flex-wrap align-items-center gap-2 mt-3">
              <span class="text-down-01 text-white">Sugestões rápidas:</span>
              <button
                type="button"
                class="br-tag interaction small"
                @click="applyQuickSearch('321.322')"
              >
                321.322 (Violão)
              </button>
              <button
                type="button"
                class="br-tag interaction small"
                @click="applyQuickSearch('Berimbau')"
              >
                Berimbau
              </button>
              <button
                type="button"
                class="br-tag interaction small"
                @click="applyQuickSearch('Pandeiro')"
              >
                Pandeiro
              </button>
              <button
                type="button"
                class="br-tag interaction small"
                @click="applyQuickSearch('421')"
              >
                421 (Flautas)
              </button>
            </div>
          </div>

          <div class="col-12 col-lg-4">
            <div class="row g-3">
              <div class="col-6 col-lg-12">
                <div class="sicim-stat-box">
                  <span class="sicim-stat-box__value">5 Grandes Classes</span>
                  <span class="sicim-stat-box__label">
                    Idiofones, Membranofones, Cordofones, Aerofones e Eletrofones
                  </span>
                </div>
              </div>
              <div class="col-6 col-lg-12">
                <div class="sicim-stat-box">
                  <span class="sicim-stat-box__value">Descrição Cumulativa</span>
                  <span class="sicim-stat-box__label">
                    Taxonomia decimal multinível com suporte a sufixos (-) e múltiplas
                    classificações (+)
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Trilha de Navegação (Breadcrumb GovBR-DS) -->
    <div class="container-lg pt-3">
      <nav class="br-breadcrumb" aria-label="Trilha de navegação">
        <ol class="crumb-list">
          <li class="crumb home">
            <RouterLink class="br-button circle" to="/" aria-label="Página inicial">
              <span class="sr-only">Página inicial</span>
              <i class="fas fa-home" aria-hidden="true"></i>
            </RouterLink>
          </li>
          <li class="crumb" data-active="active">
            <span>Página Inicial</span>
          </li>
        </ol>
      </nav>
    </div>

    <!-- Seção 1: Grandes Classes Hornbostel-Sachs -->
    <section class="py-5" aria-labelledby="classes-title">
      <div class="container-lg">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-2">
          <div>
            <h2 id="classes-title" class="text-up-04 text-bold mb-1">
              Grandes Classes Hornbostel-Sachs
            </h2>
            <p class="mb-0 text-gray-80">
              Selecione uma classe primária para filtrar os instrumentos ou navegue pela árvore
              completa.
            </p>
          </div>
          <RouterLink class="br-button secondary" to="/classificacao">
            <i class="fas fa-sitemap mr-1" aria-hidden="true"></i>
            Ver árvore de classificação
          </RouterLink>
        </div>

        <div class="row g-3">
          <div
            v-for="hsClass in hornbostelSachsClasses"
            :key="hsClass.code"
            class="col-12 col-md-6 col-lg-4"
          >
            <article class="br-card sicim-hs-card">
              <div class="card-header d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                  <span class="sicim-hs-code">{{ hsClass.code }}</span>
                  <div>
                    <h3 class="text-up-02 text-bold mb-0">{{ hsClass.name }}</h3>
                    <span class="text-down-01 text-gray-60">{{ hsClass.englishName }}</span>
                  </div>
                </div>
                <i :class="hsClass.icon" class="fa-lg text-primary" aria-hidden="true"></i>
              </div>

              <div class="card-content">
                <p class="mb-3">{{ hsClass.summary }}</p>
                <div class="text-down-01 text-bold mb-1">Exemplos de códigos:</div>
                <div class="d-flex flex-wrap gap-1">
                  <span
                    v-for="example in hsClass.examples"
                    :key="example"
                    class="br-tag small"
                  >
                    {{ example }}
                  </span>
                </div>
              </div>

              <div class="card-footer d-flex justify-content-between align-items-center">
                <button
                  type="button"
                  class="br-button"
                  :class="selectedClassCode === hsClass.code ? 'primary' : 'secondary'"
                  @click="filterByClass(hsClass.code)"
                >
                  {{
                    selectedClassCode === hsClass.code
                      ? 'Filtro ativo'
                      : `Filtrar ${hsClass.name}`
                  }}
                </button>
              </div>
            </article>
          </div>
        </div>
      </div>
    </section>

    <!-- Seção 2: Vitrine de Instrumentos (Catálogo MVIM) -->
    <section id="acervo-destaque" class="py-5 bg-white border-top border-bottom" aria-labelledby="acervo-title">
      <div class="container-lg">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-3 gap-2">
          <div>
            <h2 id="acervo-title" class="text-up-04 text-bold mb-1">
              Instrumentos em Destaque
            </h2>
            <p class="mb-0 text-gray-80">
              Fichas organológicas de referência (dados demonstrativos enquanto o catálogo em
              PostgreSQL 19 aguarda especificação).
            </p>
          </div>
          <RouterLink class="br-button secondary" to="/instrumentos">
            <i class="fas fa-list mr-1" aria-hidden="true"></i>
            Catálogo completo
          </RouterLink>
        </div>

        <!-- Filtros por Classe -->
        <div class="d-flex flex-wrap align-items-center gap-2 mb-4" role="group" aria-label="Filtrar por classe Hornbostel-Sachs">
          <button
            type="button"
            class="br-button small"
            :class="!selectedClassCode ? 'primary' : 'secondary'"
            @click="selectedClassCode = ''"
          >
            Todas as classes
          </button>
          <button
            v-for="hsClass in hornbostelSachsClasses"
            :key="hsClass.code"
            type="button"
            class="br-button small"
            :class="selectedClassCode === hsClass.code ? 'primary' : 'secondary'"
            @click="selectedClassCode = hsClass.code"
          >
            {{ hsClass.code }} · {{ hsClass.name }}
          </button>
          <button
            v-if="searchQuery || selectedClassCode"
            type="button"
            class="br-button tertiary small"
            @click="clearFilters"
          >
            Limpar filtros
          </button>
        </div>

        <div v-if="filteredInstruments.length === 0" class="br-message info" role="status">
          <div class="icon">
            <i class="fas fa-info-circle fa-lg" aria-hidden="true"></i>
          </div>
          <div class="content">
            <span class="message-title">Nenhum instrumento encontrado.</span>
            <span class="message-body">
              Tente outro termo de busca ou limpe os filtros ativos.
            </span>
          </div>
        </div>

        <div v-else class="row g-3">
          <div
            v-for="instrument in filteredInstruments"
            :key="instrument.id"
            class="col-12 col-md-6 col-lg-4"
          >
            <article class="br-card sicim-instrument-card">
              <div class="sicim-instrument-visual">
                <i :class="instrument.icon" class="fa-3x" aria-hidden="true"></i>
              </div>

              <div class="card-header">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-1 mb-1">
                  <span class="br-tag interaction small">
                    HS {{ instrument.hsCode }}
                  </span>
                  <span class="text-down-01 text-bold text-primary">
                    {{ instrument.classCode }} · {{ instrument.className }}
                  </span>
                </div>
                <h3 class="text-up-02 text-bold mb-0">{{ instrument.name }}</h3>
              </div>

              <div class="card-content">
                <p class="text-down-01 text-gray-60 mb-2">
                  <i class="fas fa-map-marker-alt mr-1" aria-hidden="true"></i>
                  {{ instrument.origin }}
                </p>
                <p class="mb-0">{{ instrument.description }}</p>
              </div>

              <div class="card-footer">
                <button
                  type="button"
                  class="br-button primary w-100"
                  @click="selectedInstrument = instrument"
                >
                  Ver detalhes e classificação
                </button>
              </div>
            </article>
          </div>
        </div>
      </div>
    </section>

    <!-- Seção 3: Concepção do SICIM (Baseada no artigo do autor) -->
    <section class="py-5" aria-labelledby="sobre-sicim-title">
      <div class="container-lg">
        <div class="row g-4 align-items-stretch">
          <div class="col-12 col-lg-7">
            <h2 id="sobre-sicim-title" class="text-up-04 text-bold mb-2">
              Concepção e Propósito do SICIM
            </h2>
            <p class="mb-3">
              Desenvolvido a partir de uma revisão exaustiva da bibliografia do sistema proposto por
              Erich von Hornbostel e Curt Sachs (1914) — incluindo traduções e ampliações posteriores
              como o projeto MIMO —, o SICIM busca resolver inconsistências lexicográficas e
              terminológicas na descrição dos níveis de classificação em português brasileiro.
            </p>
            <p class="mb-0">
              Originalmente concebido para o conjunto de ferramentas da base de dados do
              <strong>RIdIM-Brasil</strong> e ampliado para uso autônomo em pesquisas de campo e
              estudos organológicos, o sistema permite que mesmo usuários sem formação prévia em
              organologia classifiquem instrumentos passo a passo por meio de descrições cumulativas.
            </p>
          </div>

          <div class="col-12 col-lg-5">
            <article class="br-card h-100 p-3">
              <div class="card-header">
                <h3 class="text-up-02 text-bold mb-0">
                  Princípios Estruturantes (Hornbostel-Sachs)
                </h3>
              </div>
              <div class="card-content">
                <ol class="pl-3 mb-0">
                  <li class="mb-2">
                    <strong>Matéria vibrante:</strong> qual a matéria que produz o som (define o
                    primeiro nível da árvore).
                  </li>
                  <li class="mb-2">
                    <strong>Modo de execução:</strong> de que maneira essa matéria é posta a vibrar
                    pelo instrumentista.
                  </li>
                  <li class="mb-0">
                    <strong>Construção e morfologia:</strong> qual a natureza, forma e eventuais
                    recursos complementares (sufixos <code>-</code> e associações <code>+</code>).
                  </li>
                </ol>
              </div>
            </article>
          </div>
        </div>
      </div>
    </section>

    <!-- Seção 4: Acesso ao Sistema (Consulta Pública e Área Restrita) -->
    <section class="py-5 bg-white border-top" aria-labelledby="gestao-title">
      <div class="container-lg">
        <h2 id="gestao-title" class="text-up-04 text-bold mb-1">
          Navegação e Área Restrita
        </h2>
        <p class="mb-4 text-gray-80">
          A consulta à taxonomia e ao catálogo é pública; o cadastro de níveis de classificação
          Hornbostel-Sachs e de novos instrumentos ocorre exclusivamente na Área Restrita.
        </p>

        <div class="row g-3">
          <div class="col-12 col-md-4">
            <article class="br-card h-100">
              <div class="card-header d-flex align-items-center gap-2">
                <i class="fas fa-sitemap fa-lg text-primary" aria-hidden="true"></i>
                <h3 class="text-up-02 text-bold mb-0">
                  Classificação Hornbostel-Sachs
                </h3>
              </div>
              <div class="card-content">
                <p class="mb-0">
                  Explore a árvore decimal completa com classes, subclasses, grupos e subgrupos
                  organológicos.
                </p>
              </div>
              <div class="card-footer">
                <RouterLink class="br-button secondary w-100" to="/classificacao">
                  Consultar classificação
                </RouterLink>
              </div>
            </article>
          </div>

          <div class="col-12 col-md-4">
            <article class="br-card h-100">
              <div class="card-header d-flex align-items-center gap-2">
                <i class="fas fa-guitar fa-lg text-primary" aria-hidden="true"></i>
                <h3 class="text-up-02 text-bold mb-0">
                  Catálogo de Instrumentos
                </h3>
              </div>
              <div class="card-content">
                <p class="mb-0">
                  Pesquise instrumentos musicais por nome, código decimal, descrição técnica e
                  procedência.
                </p>
              </div>
              <div class="card-footer">
                <RouterLink class="br-button secondary w-100" to="/instrumentos">
                  Explorar catálogo
                </RouterLink>
              </div>
            </article>
          </div>

          <div class="col-12 col-md-4">
            <article class="br-card h-100">
              <div class="card-header d-flex align-items-center gap-2">
                <i class="fas fa-lock fa-lg text-primary" aria-hidden="true"></i>
                <h3 class="text-up-02 text-bold mb-0">
                  Área Restrita
                </h3>
              </div>
              <div class="card-content">
                <p class="mb-0">
                  Ambiente autenticado exclusivo para cadastrar níveis de classificação
                  Hornbostel-Sachs e novos instrumentos musicais.
                </p>
              </div>
              <div class="card-footer">
                <RouterLink class="br-button primary w-100" to="/area-restrita">
                  <i class="fas fa-sign-in-alt mr-1" aria-hidden="true"></i>
                  Acessar Área Restrita
                </RouterLink>
              </div>
            </article>
          </div>
        </div>
      </div>
    </section>

    <!-- Modal de Detalhes do Instrumento -->
    <InstrumentDetailModal
      :instrument="selectedInstrument"
      @close="selectedInstrument = null"
    />
  </div>
</template>
