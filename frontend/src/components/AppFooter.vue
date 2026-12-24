<script setup>
import { RouterLink } from 'vue-router'
</script>

<template>
  <footer class="br-footer mt-6" id="rodape-principal">
    <div class="container-lg">
      <div class="logo py-4">
        <div class="d-flex align-items-center">
          <span class="sicim-hs-code mr-2" aria-hidden="true">
            <i class="fas fa-guitar"></i>
          </span>
          <div class="ml-1">
            <strong class="text-white d-block">SICIM</strong>
            <span class="text-down-01 text-white">
              Sistema de Classificação de Instrumentos Musicais
            </span>
          </div>
        </div>
      </div>

      <div class="br-list horizontal pb-4" role="navigation" aria-label="Navegação do rodapé">
        <div class="row w-100">
          <div class="col-12 col-sm-6 col-md-3 mb-3">
            <div class="text-up-01 text-bold text-white mb-2">Navegação</div>
            <ul class="list-unstyled m-0 p-0">
              <li class="mb-1">
                <RouterLink class="br-item text-white px-0 py-1" to="/">Início</RouterLink>
              </li>
              <li class="mb-1">
                <RouterLink class="br-item text-white px-0 py-1" to="/classificacao">
                  Classificação Hornbostel-Sachs
                </RouterLink>
              </li>
              <li class="mb-1">
                <RouterLink class="br-item text-white px-0 py-1" to="/instrumentos">
                  Catálogo de Instrumentos
                </RouterLink>
              </li>
            </ul>
          </div>

          <div class="col-12 col-sm-6 col-md-3 mb-3">
            <div class="text-up-01 text-bold text-white mb-2">Administração</div>
            <ul class="list-unstyled m-0 p-0">
              <li class="mb-1">
                <RouterLink class="br-item text-white px-0 py-1" to="/area-restrita">
                  <i class="fas fa-lock mr-1" aria-hidden="true"></i>
                  Área Restrita
                </RouterLink>
              </li>
            </ul>
            <p class="text-down-01 text-white mt-2 mb-0">
              Cadastro de níveis de classificação e novos instrumentos exclusivo para usuários
              autenticados.
            </p>
          </div>

          <div class="col-12 col-sm-6 col-md-3 mb-3">
            <div class="text-up-01 text-bold text-white mb-2">Referências</div>
            <ul class="list-unstyled m-0 p-0">
              <li class="mb-1">
                <a
                  class="br-item text-white px-0 py-1"
                  href="https://www.gov.br/ds/home"
                  target="_blank"
                  rel="noopener noreferrer"
                >
                  Padrão Digital de Governo (GovBR-DS)
                </a>
              </li>
              <li class="mb-1">
                <a
                  class="br-item text-white px-0 py-1"
                  href="https://www.mvim.com.br/pt-br/"
                  target="_blank"
                  rel="noopener noreferrer"
                >
                  Museu Virtual de Instrumentos Musicais (MVIM)
                </a>
              </li>
              <li class="mb-1">
                <a
                  class="br-item text-white px-0 py-1"
                  href="https://mimo-international.com/"
                  target="_blank"
                  rel="noopener noreferrer"
                >
                  Musical Instrument Museums Online (MIMO)
                </a>
              </li>
            </ul>
          </div>

          <div class="col-12 col-sm-6 col-md-3 mb-3">
            <div class="text-up-01 text-bold text-white mb-2">Classificação</div>
            <p class="text-down-01 text-white mb-0">
              Estrutura organológica baseada no sistema decimal de Erich von Hornbostel e Curt Sachs
              (1914), com atualização da revisão MIMO (2011).
            </p>
          </div>
        </div>
      </div>

      <span class="br-divider my-3"></span>

      <div class="info pb-4">
        <div class="text-down-01 text-center text-white">
          SICIM — Sistema de Classificação de Instrumentos Musicais · Interface construída com
          @govbr-ds/core.
        </div>
      </div>
    </div>
  </footer>
</template>
