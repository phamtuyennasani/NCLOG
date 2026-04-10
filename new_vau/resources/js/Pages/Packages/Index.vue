<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Head, router, Link } from '@inertiajs/vue3'
import { ref, watch } from 'vue'
import Card from '@/Components/Card.vue'
import TextInput from '@/Components/TextInput.vue'
import Badge from '@/Components/Badge.vue'

const props = defineProps({
  packages: Object,
  statuses: Array,
  filters: Object,
})

const search = ref(props.filters?.search || '')

watch(search, (val) => {
  router.get(route('packages.index'), { search: val || undefined }, { preserveState: true, replace: true })
})
</script>

<template>
  <Head title="Tải hàng" />

  <AppLayout page-title="Tải hàng">
    <div class="page-header">
      <div>
        <h1 class="page-title">Quản lý tải hàng</h1>
        <p class="page-subtitle">Danh sách các chuyến tải hàng</p>
      </div>
      <form @submit.prevent="router.post(route('packages.store'), {})">
        <button type="submit" class="btn btn-primary">
          <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" x2="12" y1="5" y2="19"/><line x1="5" x2="19" y1="12" y2="12"/></svg>
          Tạo tải hàng
        </button>
      </form>
    </div>

    <Card>
      <div class="mb-4 w-64">
        <TextInput v-model="search" placeholder="Tìm mã tải hàng..." :label="''" />
      </div>

      <table class="data-table">
        <thead>
          <tr>
            <th>Mã tải hàng</th>
            <th>Tên</th>
            <th>Trạng thái</th>
            <th>Ngày tạo</th>
            <th>OPS</th>
            <th class="text-right">Thao tác</th>
          </tr>
        </thead>
        <tbody>
          <tr v-if="packages.data.length === 0">
            <td colspan="6" class="text-center text-gray-400 py-12">Chưa có tải hàng nào</td>
          </tr>
          <tr v-for="pkg in packages.data" :key="pkg.id">
            <td>
              <Link :href="route('packages.view', pkg.id)" class="font-semibold text-primary-600 hover:text-primary-800">
                {{ pkg.code }}
              </Link>
            </td>
            <td class="text-gray-700">{{ pkg.name || '—' }}</td>
            <td><Badge :variant="'cho'">{{ pkg.status || 'cho' }}</Badge></td>
            <td class="text-gray-500">{{ new Date(pkg.created_at).toLocaleDateString('vi-VN') }}</td>
            <td class="text-gray-500">{{ pkg.ops?.fullname || '—' }}</td>
            <td class="text-right">
              <Link :href="route('packages.view', pkg.id)" class="btn btn-outline btn-sm">Chi tiết</Link>
            </td>
          </tr>
        </tbody>
      </table>

      <div v-if="packages.last_page > 1" class="flex items-center justify-between mt-4 pt-4 border-t border-gray-100">
        <p class="text-sm text-gray-500">Hiển thị {{ packages.from }}–{{ packages.to }} / {{ packages.total }}</p>
        <div class="flex gap-1">
          <Link v-for="link in packages.links" :key="link.label" :href="link.url || '#'"
            :class="['px-3 py-1.5 text-sm rounded-lg border', link.active ? 'bg-primary-600 text-white border-primary-600' : 'text-gray-600 hover:bg-gray-50', !link.url ? 'opacity-40 pointer-events-none' : '']"
            v-html="link.label"
          />
        </div>
      </div>
    </Card>
  </AppLayout>
</template>
