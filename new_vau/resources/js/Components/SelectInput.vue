<script setup>
const props = defineProps({
  label: { type: String, default: '' },
  modelValue: { type: [String, Number], default: '' },
  options: { type: Array, default: () => [] },
  placeholder: { type: String, default: '-- Chọn --' },
  error: { type: String, default: '' },
  required: { type: Boolean, default: false },
  disabled: { type: Boolean, default: false },
})

const emit = defineEmits(['update:modelValue'])
</script>

<template>
  <div>
    <label v-if="props.label" class="form-label">
      {{ props.label }}<span v-if="required" class="text-red-500 ml-0.5">*</span>
    </label>
    <select
      :value="props.modelValue"
      :required="props.required"
      :disabled="props.disabled"
      class="form-select"
      :class="{ 'border-red-300 focus:ring-red-500 focus:border-red-500': props.error }"
      @change="emit('update:modelValue', $event.target.value)"
    >
      <option value="">{{ props.placeholder }}</option>
      <option v-for="opt in props.options" :key="opt.value" :value="opt.value">{{ opt.label }}</option>
    </select>
    <p v-if="props.error" class="mt-1 text-xs text-red-500">{{ props.error }}</p>
  </div>
</template>
