<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Head } from '@inertiajs/vue3'
import Card from '@/Components/Card.vue'

const props = defineProps({
  settings: Array,
  type: String,
})

const settingGroups = [
  { key: 'company', label: 'Cấu hình chung', icon: '🏢' },
  { key: 'giaodich', label: 'Giao dịch', icon: '💰' },
  { key: 'hotro', label: 'Hỗ trợ', icon: '📞' },
]
</script>

<template>
  <Head title="Cấu hình" />

  <AppLayout page-title="Cấu hình hệ thống">
    <div class="page-header">
      <div>
        <h1 class="page-title">Cấu hình</h1>
        <p class="page-subtitle">Thiết lập thông tin và cấu hình hệ thống</p>
      </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <div v-for="group in settingGroups" :key="group.key">
        <Card>
          <div class="flex items-center gap-3 mb-3">
            <span class="text-2xl">{{ group.icon }}</span>
            <div>
              <div class="font-semibold text-gray-900">{{ group.label }}</div>
            </div>
          </div>
          <p class="text-sm text-gray-500">Các cài đặt liên quan đến {{ group.label.toLowerCase() }}</p>
        </Card>
      </div>
    </div>

    <div class="mt-6">
      <Card title="Danh sách cấu hình">
        <div v-if="settings.length === 0" class="text-center text-gray-400 py-8">
          Chưa có cấu hình nào cho mục này
        </div>
        <div v-else class="space-y-3">
          <div v-for="s in settings" :key="s.id" class="flex items-center justify-between py-3 border-b border-gray-100 last:border-0">
            <div>
              <div class="font-medium text-gray-900">{{ s.namevi || s.nameen }}</div>
              <div class="text-sm text-gray-400">{{ s.descvi }}</div>
            </div>
          </div>
        </div>
      </Card>
    </div>
  </AppLayout>
</template>
