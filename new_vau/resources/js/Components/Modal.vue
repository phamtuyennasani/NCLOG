<script setup>
import { ref, onMounted, onUnmounted, watch } from 'vue'

const props = defineProps({
  show: { type: Boolean, default: false },
  title: { type: String, default: '' },
  maxWidth: { type: String, default: 'lg' }, // sm | md | lg | xl | 2xl
  closeable: { type: Boolean, default: true },
})

const emit = defineEmits(['close'])
const dialog = ref()
const showSlot = ref(props.show)

watch(
  () => props.show,
  (val) => {
    if (val) {
      document.body.style.overflow = 'hidden'
      showSlot.value = true
      dialog.value?.showModal()
    } else {
      document.body.style.overflow = ''
      setTimeout(() => {
        dialog.value?.close()
        showSlot.value = false
      }, 200)
    }
  },
  { immediate: true }
)

const close = () => {
  if (props.closeable) emit('close')
}

const onKeydown = (e) => {
  if (e.key === 'Escape') { e.preventDefault(); close() }
}

onMounted(() => document.addEventListener('keydown', onKeydown))
onUnmounted(() => {
  document.removeEventListener('keydown', onKeydown)
  document.body.style.overflow = ''
})

const maxWidthClass = {
  sm: 'sm:max-w-sm',
  md: 'sm:max-w-md',
  lg: 'sm:max-w-lg',
  xl: 'sm:max-w-xl',
  '2xl': 'sm:max-w-2xl',
}
</script>

<template>
  <dialog
    ref="dialog"
    class="z-50 m-0 min-h-full min-w-full bg-transparent backdrop:bg-gray-500/75"
  >
    <div class="fixed inset-0 overflow-y-auto px-4 py-6 sm:px-0" scroll-region>
      <Transition
        enter-active-class="ease-out duration-300"
        enter-from-class="opacity-0"
        enter-to-class="opacity-100"
        leave-active-class="ease-in duration-200"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
      >
        <div v-if="show" class="fixed inset-0" @click="close">
          <div class="absolute inset-0 bg-gray-500/75" />
        </div>
      </Transition>

      <Transition
        enter-active-class="ease-out duration-300"
        enter-from-class="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        enter-to-class="opacity-100 translate-y-0 sm:scale-100"
        leave-active-class="ease-in duration-200"
        leave-from-class="opacity-100 translate-y-0 sm:scale-100"
        leave-to-class="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
      >
        <div
          v-if="showSlot"
          class="mb-6 overflow-hidden rounded-xl bg-white shadow-2xl transition-all sm:mx-auto sm:w-full"
          :class="maxWidthClass[maxWidth] || 'sm:max-w-lg'"
        >
          <!-- Header -->
          <div v-if="title" class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
            <h3 class="font-semibold text-gray-900">{{ title }}</h3>
            <button v-if="closeable" class="p-1 rounded-lg text-gray-400 hover:bg-gray-100 hover:text-gray-600" @click="close">
              <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
          </div>
          <!-- Body -->
          <div class="px-5 py-4">
            <slot />
          </div>
          <!-- Footer -->
          <div v-if="$slots.footer" class="px-5 py-4 border-t border-gray-100 flex items-center justify-end gap-3">
            <slot name="footer" />
          </div>
        </div>
      </Transition>
    </div>
  </dialog>
</template>
