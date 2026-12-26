<script setup>
import { RouterLink } from 'vue-router'

defineProps({
  title: {
    type: String,
    default: 'Módulo em Especificação',
  },
  description: {
    type: String,
    default:
      'Este módulo aguarda a conclusão do Gate de Especificação (Suposição Zero) antes da implementação das regras de negócio e integração com o PostgreSQL 19.',
  },
})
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
          <span>{{ title }}</span>
        </li>
      </ol>
    </nav>

    <div class="br-card p-4">
      <h1 class="text-up-04 text-bold mb-2">{{ title }}</h1>
      <p class="mb-4">{{ description }}</p>

      <div class="br-message info mb-4" role="status">
        <div class="icon">
          <i class="fas fa-clipboard-check fa-lg" aria-hidden="true"></i>
        </div>
        <div class="content">
          <span class="message-title">Gate de Especificação (Suposição Zero)</span>
          <span class="message-body">
            Os campos, regras de validação da árvore Hornbostel-Sachs e tabelas no PostgreSQL 19
            serão implementados após aprovação da especificação em <code>docs/specs/</code>.
          </span>
        </div>
      </div>

      <RouterLink class="br-button primary" to="/">
        <i class="fas fa-arrow-left mr-1" aria-hidden="true"></i>
        Voltar para a Página Inicial
      </RouterLink>
    </div>
  </div>
</template>
