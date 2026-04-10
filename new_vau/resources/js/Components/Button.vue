<script setup>
defineProps({
  variant: { type: String, default: 'primary' }, // primary | outline | danger | ghost
  size: { type: String, default: 'md' },          // sm | md | lg
  loading: { type: Boolean, default: false },
  disabled: { type: Boolean, default: false },
  type: { type: String, default: 'button' },
})
</script>

<template>
  <button
    :type="type"
    :disabled="disabled || loading"
    :class="[
      'btn',
      variant === 'primary' ? 'btn-primary' : '',
      variant === 'outline' ? 'btn-outline' : '',
      variant === 'danger' ? 'btn-danger' : '',
      variant === 'ghost' ? 'hover:bg-gray-100 text-gray-600' : '',
      size === 'sm' ? 'btn-sm' : '',
      size === 'lg' ? 'px-6 py-3 text-base' : '',
    ]"
  >
    <svg v-if="loading" class="animate-spin w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
      <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
      <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8V0C5.373 0 0 5.373 0 12h4z"/>
    </svg>
    <slot />
  </button>
</template>
