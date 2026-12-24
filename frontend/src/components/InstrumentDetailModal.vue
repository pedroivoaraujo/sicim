<script setup>
defineProps({
  instrument: {
    type: Object,
    default: null,
  },
})

const emit = defineEmits(['close'])
</script>

<template>
  <div
    v-if="instrument"
    class="br-scrim foco active"
    role="dialog"
    aria-modal="true"
    :aria-labelledby="`modal-title-${instrument.id}`"
    @click.self="emit('close')"
  >
    <div class="br-modal medium" style="margin: auto">
      <div class="br-modal-header d-flex justify-content-between align-items-center">
        <div>
          <span class="br-tag interaction small mb-1">
            Hornbostel-Sachs {{ instrument.hsCode }}
          </span>
          <h2 :id="`modal-title-${instrument.id}`" class="modal-title mb-0">
            {{ instrument.name }}
          </h2>
        </div>
        <button
          class="br-button circle small"
          type="button"
          aria-label="Fechar ficha catalográfica"
          @click="emit('close')"
        >
          <i class="fas fa-times" aria-hidden="true"></i>
        </button>
      </div>

      <div class="br-modal-body">
        <p class="mb-3">{{ instrument.description }}</p>

        <dl class="row mb-0">
          <dt class="col-sm-4 text-bold">Grande Classe</dt>
          <dd class="col-sm-8">{{ instrument.classCode }} — {{ instrument.className }}</dd>

          <dt class="col-sm-4 text-bold">Subcategoria</dt>
          <dd class="col-sm-8">{{ instrument.subcategory }}</dd>

          <dt class="col-sm-4 text-bold">Origem / Tradição</dt>
          <dd class="col-sm-8">{{ instrument.origin }}</dd>

          <dt class="col-sm-4 text-bold">Materiais</dt>
          <dd class="col-sm-8 mb-0">{{ instrument.materials }}</dd>
        </dl>
      </div>

      <div class="br-modal-footer justify-content-end">
        <button class="br-button primary" type="button" @click="emit('close')">
          Fechar ficha
        </button>
      </div>
    </div>
  </div>
</template>
