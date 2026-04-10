<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Head, Link, router } from '@inertiajs/vue3'
import { ref, watch } from 'vue'
import Card from '@/Components/Card.vue'
import TextInput from '@/Components/TextInput.vue'
import Badge from '@/Components/Badge.vue'

const props = defineProps({
  congNos: Object,
  statuses: Array,
  filters: Object,
})

const search = ref(props.filters?.search || '')

watch(search, (val) => {
  router.get(route('congno.index'), { search: val || undefined }, { preserveState: true, replace: true })
})
</script>

<template>
  <Head title="Công nợ" />

  <AppLayout page-title="Công nợ CTV">
    <div class="page-header">
      <div>
        <h1 class="page-title">Quản lý công nợ</h1>
        <p class="page-subtitle">Theo dõi công nợ cộng tác viên</p>
      </div>
      <div class="flex gap-2">
        <Link :href="route('congno.daily.index')" class="btn btn-outline">Công nợ Đại lý</Link>
      </div>
    </div>

    <Card>
      <div class="mb-4 w-64">
        <TextInput v-model="search" placeholder="Tìm số hóa đơn..." :label="''" />
      </div>

      <table class="data-table">
        <thead>
          <tr>
            <th>Số hóa đơn</th>
            <th>Từ ngày</th>
            <th>Đến ngày</th>
            <th>CTV</th>
            <th>Trạng thái</th>
            <th>Ngày tạo</th>
          </tr>
        </thead>
        <tbody>
          <tr v-if="congNos.data.length === 0">
            <td colspan="6" class="text-center text-gray-400 py-12">Chưa có công nợ nào</td>
          </tr>
          <tr v-for="cn in congNos.data" :key="cn.id">
            <td class="font-medium text-gray-900">{{ cn.sohoadon || '—' }}</td>
            <td class="text-gray-500">{{ cn.tungay || '—' }}</td>
            <td class="text-gray-500">{{ cn.denngay || '—' }}</td>
            <td class="text-gray-700">{{ cn.ctv?.fullname || '—' }}</td>
            <td><Badge variant="primary">{{ cn.status?.namevi || cn.status }}</Badge></td>
            <td class="text-gray-500">{{ new Date(cn.created_at).toLocaleDateString('vi-VN') }}</td>
          </tr>
        </tbody>
      </table>

      <div v-if="congNos.last_page > 1" class="flex items-center justify-between mt-4 pt-4 border-t border-gray-100">
        <p class="text-sm text-gray-500">Hiển thị {{ congNos.from }}–{{ congNos.to }} / {{ congNos.total }}</p>
        <div class="flex gap-1">
          <Link v-for="link in congNos.links" :key="link.label" :href="link.url || '#'"
            :class="['px-3 py-1.5 text-sm rounded-lg border', link.active ? 'bg-primary-600 text-white border-primary-600' : 'text-gray-600 hover:bg-gray-50', !link.url ? 'opacity-40 pointer-events-none' : '']"
            v-html="link.label"
          />
        </div>
      </div>
    </Card>
  </AppLayout>
</template>
