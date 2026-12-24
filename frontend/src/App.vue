<script setup>
import { RouterView } from 'vue-router'
import AppFooter from '@/components/AppFooter.vue'
import AppHeader from '@/components/AppHeader.vue'
</script>

<template>
  <div class="template-base">
    <AppHeader />

    <main id="conteudo-principal" tabindex="-1">
      <RouterView />
    </main>

    <AppFooter />
  </div>
</template>
