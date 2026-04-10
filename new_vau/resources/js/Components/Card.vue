<script setup>
defineProps({
  title: { type: String, default: '' },
  headerRight: { type: Boolean, default: false },
})
</script>

<template>
  <div class="card">
    <div v-if="title || $slots.header" class="card-header">
      <slot name="header">
        <h3 class="text-sm font-semibold text-gray-900">{{ title }}</h3>
      </slot>
      <slot name="header-right" />
    </div>
    <div class="card-body">
      <slot />
    </div>
  </div>
</template>
