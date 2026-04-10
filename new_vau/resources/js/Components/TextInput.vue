<script setup>
import { onMounted, ref } from 'vue'

const props = defineProps({
  label: { type: String, default: '' },
  placeholder: { type: String, default: '' },
  modelValue: { type: [String, Number], default: '' },
  type: { type: String, default: 'text' },
  error: { type: String, default: '' },
  required: { type: Boolean, default: false },
  disabled: { type: Boolean, default: false },
  hint: { type: String, default: '' },
  autofocus: { type: Boolean, default: false },
})

const emit = defineEmits(['update:modelValue'])
const input = ref(null)

onMounted(() => {
  if (props.autofocus && input.value) {
    input.value.focus()
  }
})
</script>

<template>
  <div>
    <label v-if="label" class="form-label">
      {{ label }}<span v-if="required" class="text-red-500 ml-0.5">*</span>
    </label>
    <input
      ref="input"
      :type="type"
      :value="modelValue"
      :placeholder="placeholder"
      :required="required"
      :disabled="disabled"
      class="form-input"
      :class="{ 'border-red-300 focus:ring-red-500 focus:border-red-500': error }"
      @input="emit('update:modelValue', $event.target.value)"
    />
    <p v-if="error" class="mt-1 text-xs text-red-500">{{ error }}</p>
    <p v-else-if="hint" class="mt-1 text-xs text-gray-400">{{ hint }}</p>
  </div>
</template>
