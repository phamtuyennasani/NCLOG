<script setup>
defineProps({
  variant: { type: String, default: 'default' }, // default | success | warning | danger | info
  solid: { type: Boolean, default: false },
})

const classes = {
  default: 'badge-gray',
  success: 'badge-success',
  warning: 'badge-warning',
  danger: 'badge-danger',
  primary: 'badge-primary',
}
</script>

<template>
  <span :class="['badge', solid ? 'bg-current text-white' : classes[variant] || 'badge-gray']">
    <slot />
  </span>
</template>
